{{-- resources/views/admin/seolinks/form.blade.php  (used for both create and edit) --}}
@include('admin.top-header')

<div class="main-section">
    @include('admin.header')

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">

    <style>
        :root { --bg:#f1f2f4; --surface:#fff; --border:#e3e5e8; --text-primary:#202223; --text-secondary:#6d7175; --text-hint:#8c9196; --accent:#303d89; --radius-sm:8px; --radius-md:12px; --font:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; }
        .cat-page{background:var(--bg);padding:24px 28px;min-height:100vh;font-family:var(--font);color:var(--text-primary);box-sizing:border-box}
        .cat-page *{box-sizing:border-box}
        .cat-page-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px}
        .cat-page-header h1{font-size:20px;font-weight:650;margin:0}
        .cat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:24px}
        .form-field{margin-bottom:18px}
        .form-field label{display:block;font-size:12.5px;font-weight:600;color:var(--text-secondary);margin-bottom:6px}
        .hint{font-size:11.5px;color:var(--text-hint);margin-top:4px}
        .form-control-styled{width:100%;height:40px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 12px;font-size:13.5px;font-family:var(--font);outline:none;background:var(--surface)}
        textarea.form-control-styled{height:auto;padding:10px 12px;resize:vertical;font-family:ui-monospace,Menlo,Consolas,monospace;font-size:13px;line-height:1.6}
        .form-control-styled:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(48,61,137,.12)}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .form-error{color:#b22222;font-size:12px;margin-top:5px}
        .gallery-row{border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;margin-bottom:14px;background:var(--bg)}
        .btn-primary-dash,.btn-secondary-dash{display:inline-flex;align-items:center;gap:6px;border-radius:var(--radius-sm);padding:9px 18px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none!important}
        .btn-primary-dash{background:var(--accent);color:#fff!important;border:none}
        .btn-secondary-dash{background:var(--surface);color:var(--text-primary)!important;border:1px solid var(--border)}
        .form-actions{display:flex;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid var(--border)}
        .checkbox-row{display:flex;align-items:center;gap:6px;font-size:13px}
        .checkbox-row input{width:auto;height:auto}
        .select2-container{width:100%!important}
        .select2-container--default .select2-selection--single{height:40px;border:1px solid var(--border);border-radius:var(--radius-sm)}
        .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:38px;padding-left:12px;font-size:13.5px}
        .select2-container--default .select2-selection--single .select2-selection__arrow{height:38px}
        @media(max-width:700px){.form-row{grid-template-columns:1fr}}
    </style>

    @php $isEdit = $section->exists; @endphp

    <div class="app-content content container-fluid">
        <div class="cat-page">

            <div class="cat-page-header">
                <h1>{{ $isEdit ? 'Edit' : 'Add' }} SEO Link Section</h1>
                <a href="{{ route('admin.seo-links.index') }}" class="btn-secondary-dash"><i class="fa fa-arrow-left"></i> Back to List</a>
            </div>

            <div class="cat-card">
                @if($errors->any())
                    <div style="border:1px solid #f1b5b5;background:#fff4f4;color:#8a1f1f;border-radius:8px;padding:14px 16px;margin-bottom:18px;font-size:13px">
                        <strong>Please fix the following:</strong>
                        <ul style="margin:6px 0 0;padding-left:18px">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" novalidate
                    action="{{ $isEdit ? route('admin.seo-links.update', $section) : route('admin.seo-links.store') }}">
                    @csrf
                    @if($isEdit) @method('PUT') @endif

                    <div class="form-row">
                        <div class="form-field">
                            <label for="page_type">Page Type</label>
                            <select id="page_type" name="page_type" class="form-control-styled" required>
                                <option value="">Select page type</option>
                                @foreach($types as $key => $label)
                                    <option value="{{ $key }}" {{ old('page_type', $section->page_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="page_id">Attach To Page</label>
                            <select id="page_id" name="page_id" class="form-control-styled" required>
                                <option value="">Select page</option>
                            </select>
                            <div class="hint">The links show only on this page. Each page can have one section.</div>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="title">Section Heading</label>
                        <input type="text" id="title" name="title" class="form-control-styled"
                            value="{{ old('title', $section->title) }}" placeholder="e.g. Explore More About {Ladakh}" required>
                        <div class="hint">Put a word in curly braces to highlight it in colour, e.g. <code>Explore More About {Ladakh}</code></div>
                    </div>

                    <div class="form-field">
                        <label class="checkbox-row">
                            <input type="hidden" name="status" value="0">
                            <input type="checkbox" name="status" value="1" {{ old('status', $section->status ?? 1) ? 'checked' : '' }}>
                            Active (show on the website)
                        </label>
                    </div>

                    <div class="form-field">
                        <label>Tabs &amp; Links</label>
                        <div id="tab-rows"></div>
                        <button type="button" class="btn-secondary-dash" id="add-tab"><i class="fa fa-plus"></i> Add Tab</button>
                        <div class="hint" style="margin-top:10px">
                            One link per line in the format <code>Link text | URL</code> — e.g.
                            <code>Trekking in Ladakh | /destinations/ladakh/trekking</code>. Duplicate URLs are removed automatically.
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary-dash"><i class="fa fa-check"></i> Save Section</button>
                        <a href="{{ route('admin.seo-links.index') }}" class="btn-secondary-dash">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const pageOptions = @json($pageOptions);
    const existingTabs = @json($tabs);
    const selectedPageId = @json((string) old('page_id', $section->page_id));

    function escapeHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    // ---- Tabs repeater ----
    let tabIndex = 0;
    function addTab(label = '', links = '') {
        const i = tabIndex++;
        const row = document.createElement('div');
        row.className = 'gallery-row';
        row.innerHTML = `
            <div class="form-field">
                <label>Tab Name</label>
                <input type="text" name="tabs[${i}][label]" class="form-control-styled" placeholder="e.g. More Things to do in Ladakh" value="${escapeHtml(label)}">
            </div>
            <div class="form-field">
                <label>Links <span class="hint">(Link text | URL — one per line)</span></label>
                <textarea name="tabs[${i}][links]" class="form-control-styled" rows="8"
                    placeholder="Honeymoon in Ladakh | /destinations/ladakh/honeymoon&#10;Trekking in Ladakh | /destinations/ladakh/trekking">${escapeHtml(links)}</textarea>
            </div>
            <button type="button" class="btn-secondary-dash remove-tab"><i class="fa fa-trash"></i> Remove Tab</button>`;
        document.getElementById('tab-rows').appendChild(row);
        row.querySelector('.remove-tab').addEventListener('click', () => row.remove());
    }
    document.getElementById('add-tab').addEventListener('click', () => addTab());
    existingTabs.forEach(t => addTab(t.label, t.links));

    // ---- Page dropdown follows Page Type ----
    function fillPages(type, selected) {
        const $p = window.jQuery('#page_id');
        $p.html('<option value="">Select page</option>');
        (pageOptions[type] || []).forEach(o => $p.append(new Option(o.name, o.id, false, String(o.id) === String(selected))));
        $p.trigger('change.select2');
    }

    window.addEventListener('load', function () {
        const $ = window.jQuery;
        if (!$) return;
        if ($.fn.select2) $('#page_id').select2({ width: '100%' });
        $('#page_type').on('change', function () { fillPages(this.value, ''); });
        if ($('#page_type').val()) fillPages($('#page_type').val(), selectedPageId);
    });
</script>

@include('admin.footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>