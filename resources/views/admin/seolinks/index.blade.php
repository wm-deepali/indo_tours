{{-- resources/views/admin/seolinks/index.blade.php --}}
@include('admin.top-header')

<div class="main-section">
    @include('admin.header')

    <style>
        :root { --bg:#f1f2f4; --surface:#fff; --border:#e3e5e8; --text-primary:#202223; --text-secondary:#6d7175; --accent:#303d89; --radius-sm:8px; --radius-md:12px; --font:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; }
        .cat-page{background:var(--bg);padding:24px 28px;min-height:100vh;font-family:var(--font);color:var(--text-primary);box-sizing:border-box}
        .cat-page-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px}
        .cat-page-header h1{font-size:20px;font-weight:650;margin:0}
        .cat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);overflow:auto}
        .cat-table{width:100%;border-collapse:collapse;font-size:13.5px}
        .cat-table th{text-align:left;padding:12px 16px;font-size:12px;color:var(--text-secondary);border-bottom:1px solid var(--border);background:#fafbfb}
        .cat-table td{padding:12px 16px;border-bottom:1px solid var(--border);vertical-align:middle}
        .btn-primary-dash,.btn-secondary-dash{display:inline-flex;align-items:center;gap:6px;border-radius:var(--radius-sm);padding:8px 16px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none!important}
        .btn-primary-dash{background:var(--accent);color:#fff!important;border:none}
        .btn-secondary-dash{background:var(--surface);color:var(--text-primary)!important;border:1px solid var(--border)}
        .pill{display:inline-block;padding:2px 10px;border-radius:999px;font-size:11.5px;font-weight:600}
        .pill-on{background:#e6f4ea;color:#1e7a3a}.pill-off{background:#f1f2f4;color:#6d7175}
        .flash{background:#e6f4ea;color:#1e7a3a;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:13px}
    </style>

    <div class="app-content content container-fluid">
        <div class="cat-page">
            <div class="cat-page-header">
                <h1>SEO Link Sections</h1>
                <a href="{{ route('admin.seo-links.create') }}" class="btn-primary-dash"><i class="fa fa-plus"></i> Add Section</a>
            </div>

            @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif

            <div class="cat-card">
                <table class="cat-table">
                    <thead>
                        <tr><th>Heading</th><th>Page Type</th><th>Attached To</th><th>Tabs</th><th>Status</th><th style="width:170px">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($sections as $s)
                            <tr>
                                <td>{{ $s->title }}</td>
                                <td>{{ $s->typeLabel() }}</td>
                                <td>{{ $s->pageName() }}</td>
                                <td>{{ $s->tabs_count }}</td>
                                <td><span class="pill {{ $s->status ? 'pill-on' : 'pill-off' }}">{{ $s->status ? 'Active' : 'Hidden' }}</span></td>
                                <td>
                                    <a href="{{ route('admin.seo-links.edit', $s) }}" class="btn-secondary-dash"><i class="fa fa-pencil"></i> Edit</a>
                                    <form action="{{ route('admin.seo-links.destroy', $s) }}" method="POST" style="display:inline"
                                        onsubmit="return confirm('Delete this link section?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-secondary-dash" type="submit"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;padding:32px;color:#6d7175">No link sections yet. Add one to attach links to a page.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px">{{ $sections->links() }}</div>
        </div>
    </div>
</div>

@include('admin.footer')