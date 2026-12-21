<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoLinkSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SeoLinkSectionController extends Controller
{
    public function index()
    {
        $sections = SeoLinkSection::withCount('tabs')->latest()->paginate(20);
        return view('admin.seolinks.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.seolinks.form', $this->formData(new SeoLinkSection(['status' => 1])));
    }

    public function store(Request $request)
    {
        $this->save($request, new SeoLinkSection());
        return redirect()->route('admin.seo-links.index')->with('success', 'Link section created.');
    }

    public function edit(SeoLinkSection $seo_link)
    {
        return view('admin.seolinks.form', $this->formData($seo_link));
    }

    public function update(Request $request, SeoLinkSection $seo_link)
    {
        $this->save($request, $seo_link);
        return redirect()->route('admin.seo-links.index')->with('success', 'Link section updated.');
    }

    public function destroy(SeoLinkSection $seo_link)
    {
        $seo_link->delete(); // tabs + links cascade
        return back()->with('success', 'Link section deleted.');
    }

    // ------------------------------------------------------------------

    private function formData(SeoLinkSection $section): array
    {
        // Page options per type, for the searchable "Attach to" dropdown
        $pageOptions = [];
        foreach (SeoLinkSection::TYPES as $type => [$class, $label, $col]) {
            $pageOptions[$type] = class_exists($class)
                ? $class::orderBy($col)->get(['id', $col])->map(fn($r) => ['id' => $r->id, 'name' => $r->{$col}])->values()
                : [];
        }

        // Existing tabs -> editor rows (links serialised as "Label | URL" lines)
        $tabs = old('tabs');
        if ($tabs === null) {
            $tabs = $section->exists
                ? $section->tabs()->with('links')->get()->map(fn($t) => [
                    'label' => $t->label,
                    'links' => $t->links->map(fn($l) => $l->label . ' | ' . $l->url)->implode("\n"),
                ])->values()->all()
                : [['label' => '', 'links' => '']];
        }

        return [
            'section'     => $section,
            'types'       => collect(SeoLinkSection::TYPES)->map(fn($c) => $c[1])->all(),
            'pageOptions' => $pageOptions,
            'tabs'        => array_values($tabs),
        ];
    }

    private function save(Request $request, SeoLinkSection $section): void
    {
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'page_type' => ['required', Rule::in(array_keys(SeoLinkSection::TYPES))],
            'page_id'   => [
                'required', 'integer',
                Rule::unique('seo_link_sections')
                    ->where('page_type', $request->page_type)
                    ->ignore($section->id),
            ],
            'status'    => 'nullable|boolean',
            'tabs'              => 'required|array|min:1',
            'tabs.*.label'      => 'required|string|max:255',
            'tabs.*.links'      => 'required|string',
        ], [
            'page_id.unique' => 'This page already has a link section — edit that one instead.',
            'tabs.*.label.required' => 'Every tab needs a name.',
            'tabs.*.links.required' => 'Every tab needs at least one link.',
        ]);

        $parsed = $this->parseTabs($data['tabs']);

        DB::transaction(function () use ($section, $data, $parsed) {
            $section->fill([
                'title'     => $data['title'],
                'page_type' => $data['page_type'],
                'page_id'   => $data['page_id'],
                'status'    => (int) ($data['status'] ?? 0),
            ])->save();

            $section->tabs()->delete(); // cascades to links; rebuilt below

            foreach ($parsed as $ti => $tab) {
                $t = $section->tabs()->create(['label' => $tab['label'], 'sort_order' => $ti]);
                foreach ($tab['links'] as $li => $link) {
                    $t->links()->create($link + ['sort_order' => $li]);
                }
            }
        });
    }

    /**
     * "Label | URL" per line -> rows. Blocks bad URLs and drops duplicates
     * (same URL anywhere in the same section).
     */
    private function parseTabs(array $tabs): array
    {
        $errors = [];
        $seen = [];
        $out = [];

        foreach ($tabs as $ti => $tab) {
            $links = [];
            foreach (preg_split('/\r?\n/', $tab['links']) as $n => $line) {
                $line = trim($line);
                if ($line === '') continue;

                $parts = array_map('trim', explode('|', $line, 2));
                if (count($parts) < 2 || $parts[0] === '' || $parts[1] === '') {
                    $errors["tabs.$ti.links"][] = "Tab \"{$tab['label']}\", line " . ($n + 1) . ": use the format  Label | URL";
                    continue;
                }

                [$label, $url] = $parts;
                if (!preg_match('#^(https?://|/)#i', $url)) {
                    $errors["tabs.$ti.links"][] = "Tab \"{$tab['label']}\", line " . ($n + 1) . ": URL must start with http(s):// or /";
                    continue;
                }

                $key = rtrim(strtolower($url), '/');
                if (isset($seen[$key])) continue; // duplicate URL in this section
                $seen[$key] = true;

                $links[] = ['label' => mb_substr($label, 0, 255), 'url' => mb_substr($url, 0, 500)];
            }
            $out[] = ['label' => $tab['label'], 'links' => $links];
        }

        if ($errors) throw ValidationException::withMessages($errors);

        return $out;
    }
}