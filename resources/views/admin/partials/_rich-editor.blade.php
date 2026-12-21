<link rel="stylesheet" href="{{ asset('vendor/ckeditor5/ckeditor5/ckeditor5.css') }}">
<style>
    .ck-editor__editable_inline {
        min-height: 250px;
    }
</style>
<script src="{{ asset('vendor/ckeditor5/ckeditor5/ckeditor5.umd.js') }}"></script>
<script>
    (function () {
        const C = CKEDITOR;

        @json($ids).forEach(id => {
            const textarea = document.getElementById(id);
            if (!textarea) return;

            C.ClassicEditor.create({
                attachTo: textarea,
                licenseKey: 'GPL',
                plugins: [C.Essentials, C.Paragraph, C.Heading, C.Bold, C.Italic, C.Underline,
                C.Strikethrough, C.Link, C.List, C.BlockQuote, C.Table, C.TableToolbar,
                C.Image, C.ImageInsert, C.HorizontalLine, C.PasteFromOffice],
                toolbar: ['heading', '|', 'bold', 'italic', 'underline', 'strikethrough', 'link', '|',
                    'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'insertImage',
                    'horizontalLine', '|', 'undo', 'redo'],
                image: { insert: { integrations: ['url'] } },
                table: { contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'] },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' }
                    ]
                },
            }).then(editor => {
                editor.model.document.on('change:data', () => {
                    editor.updateSourceElement();
                    textarea.dispatchEvent(new Event('input', { bubbles: true }));
                });
            }).catch(console.error);
        });
    })();
</script>