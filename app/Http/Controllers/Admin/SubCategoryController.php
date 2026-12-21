<?php
// app/Http/Controllers/Admin/SubCategoryController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{
    // No longer editable; listed so old uploads are removed when a sub category is deleted
    private const IMAGE_FIELDS = ['banner_image_one', 'banner_image_two', 'cta_image', 'og_image', 'twitter_card_image'];

    public function index()
    {
        $subCategories = SubCategory::with('category')->latest()->paginate(20);

        return view('admin.subcategory.index', compact('subCategories'));
    }

    public function create()
    {
        return view('admin.subcategory.create', ['categories' => $this->categories()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['status'] = $data['status'] ?? 'draft';

        SubCategory::create($data);

        return $this->success($request, 'Sub Category added successfully.');
    }

    public function edit(SubCategory $subcategory)
    {
        return view('admin.subcategory.edit', [
            'subCategory' => $subcategory,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, SubCategory $subcategory)
    {
        $data = $this->validatedData($request);
        $data['status'] = $data['status'] ?? $subcategory->status;

        // Only these fields change; old page content and SEO values stay in the database
        $subcategory->update($data);

        return $this->success($request, 'Sub Category updated successfully.');
    }

    public function destroy(SubCategory $subcategory)
    {
        $paths = collect(self::IMAGE_FIELDS)
            ->map(fn($field) => $subcategory->{$field})
            ->merge($subcategory->highlights()->pluck('icon_image'))
            ->filter()->all();

        $subcategory->delete();
        Storage::disk('public')->delete($paths);

        return redirect()->route('admin.subcategories.index')->with('success', 'Sub Category deleted successfully.');
    }

    private function categories()
    {
        return Category::orderBy('name')->get(['id', 'name']);
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'status' => 'nullable|in:draft,published,unpublished',
            'header_sort_order' => 'nullable|integer|min:0',
        ], [], [
            'category_id' => 'parent category',
            'name' => 'sub category name',
        ]);

        $data['show_in_header'] = $request->boolean('show_in_header');
        $data['header_sort_order'] = $data['header_sort_order'] ?? 0;

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $original = $slug = Str::slug($name);
        $i = 1;

        while (SubCategory::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }

        return $slug;
    }

    private function success(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json(['redirect' => route('admin.subcategories.index')]);
        }

        return redirect()->route('admin.subcategories.index')->with('success', $message);
    }
}
