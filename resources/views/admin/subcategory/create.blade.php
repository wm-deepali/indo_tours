{{-- resources/views/admin/subcategory/create.blade.php --}}
@include('admin.top-header')

<div class="main-section">
    @include('admin.header')
    @include('admin.subcategory._form')
</div>

@include('admin.partials._ajax-form', ['formId' => 'subcategory-form'])
@include('admin.footer')
