{{-- resources/views/admin/subcategory/_form.blade.php (shared by create and edit) --}}
@php $subCategory = $subCategory ?? null; @endphp

<style>
    .cat-page { background:#f1f2f4; padding:24px 28px; min-height:100vh; font-family:'Inter',-apple-system,sans-serif; color:#202223; }
    .cat-page * { box-sizing:border-box; }
    .cat-page-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:20px; }
    .cat-page-header h1 { font-size:20px; font-weight:650; margin:0; }
    .cat-breadcrumb { font-size:12.5px; color:#8c9196; margin-top:3px; }
    .cat-breadcrumb a { color:#303d89; }
    .cat-breadcrumb span { margin:0 5px; }
    .cat-card { background:#fff; border:1px solid #e3e5e8; border-radius:12px; overflow:hidden; }
    .cat-body { padding:24px; }
    .form-field { margin-bottom:18px; }
    .form-field label { display:block; font-size:12.5px; font-weight:600; color:#6d7175; margin-bottom:6px; }
    .form-field .hint { font-size:11.5px; color:#8c9196; margin-top:4px; }
    .form-field .checkbox-row { display:flex; align-items:center; gap:6px; font-size:13px; color:#202223; }
    .form-control-styled { width:100%; height:40px; border:1px solid #e3e5e8; border-radius:8px; padding:0 12px; font-size:13.5px; background:#fff; outline:none; }
    .form-control-styled:focus { border-color:#303d89; box-shadow:0 0 0 3px rgba(48,61,137,.12); }
    .form-error { color:#b22222; font-size:12px; margin-top:5px; }
    .form-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:14px; }
    .form-actions { display:flex; gap:10px; padding:20px 24px; border-top:1px solid #e3e5e8; }
    .btn-primary-dash, .btn-secondary-dash { display:inline-flex; align-items:center; gap:6px; border-radius:8px; padding:9px 18px; font-size:13px; font-weight:600; cursor:pointer; text-decoration:none !important; }
    .btn-primary-dash { background:#303d89; color:#fff !important; border:none; }
    .btn-secondary-dash { background:#fff; color:#202223 !important; border:1px solid #e3e5e8; }
</style>

<div class="app-content content container-fluid">
    <div class="cat-page">
        <div class="cat-page-header">
            <div>
                <h1>{{ $subCategory ? 'Edit' : 'Add' }} Sub Category</h1>
                <div class="cat-breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span>
                    <a href="{{ route('admin.subcategories.index') }}">Sub Categories</a><span>›</span>
                    {{ $subCategory ? 'Edit' : 'Add' }}
                </div>
            </div>
            <a href="{{ route('admin.subcategories.index') }}" class="btn-secondary-dash">
                <i class="fa fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="cat-card">
            <form id="subcategory-form" method="POST" novalidate
                action="{{ $subCategory ? route('admin.subcategories.update', $subCategory) : route('admin.subcategories.store') }}">
                @csrf
                @if($subCategory) @method('PUT') @endif

                <div id="form-alert" class="form-alert" style="display:none" role="alert"></div>

                <div class="cat-body">
                    <div class="form-field">
                        <label for="category_id">Parent Category</label>
                        <select id="category_id" name="category_id" class="form-control-styled" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $subCategory?->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-field">
                        <label for="name">Sub Category Name</label>
                        <input type="text" id="name" name="name" class="form-control-styled"
                            value="{{ old('name', $subCategory?->name) }}" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-field">
                        <label for="slug">Slug</label>
                        <input type="text" id="slug" class="form-control-styled" readonly
                            value="{{ $subCategory?->slug }}" placeholder="Auto-generated from name on save">
                    </div>

                    <div class="form-field">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control-styled">
                            @foreach(['draft' => 'Draft', 'published' => 'Published', 'unpublished' => 'Unpublished'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $subCategory?->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-field">
                            <label>Header Menu</label>
                            <input type="hidden" name="show_in_header" value="0">
                            <label class="checkbox-row">
                                <input type="checkbox" name="show_in_header" value="1" @checked(old('show_in_header', $subCategory?->show_in_header))>
                                Show in header menu accordion
                            </label>
                        </div>
                        <div class="form-field">
                            <label for="header_sort_order">Header Sort Order</label>
                            <input type="number" min="0" id="header_sort_order" name="header_sort_order" class="form-control-styled"
                                value="{{ old('header_sort_order', $subCategory?->header_sort_order ?? 0) }}">
                            @error('header_sort_order') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" id="save-btn" class="btn-primary-dash">
                        <i class="fa fa-check"></i> {{ $subCategory ? 'Update' : 'Save' }} Sub Category
                    </button>
                    <a href="{{ route('admin.subcategories.index') }}" class="btn-secondary-dash">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
