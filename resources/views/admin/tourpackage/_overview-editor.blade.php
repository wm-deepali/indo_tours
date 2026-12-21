<link rel="stylesheet" href="{{ asset('vendor/ckeditor5/ckeditor5/ckeditor5.css') }}">
<style>.ck-editor__editable_inline { min-height: 220px; }</style>

<script src="{{ asset('vendor/ckeditor5/ckeditor5/ckeditor5.umd.js') }}"></script>
<script>
(function () {
    const { ClassicEditor, Essentials, Paragraph, Heading, Bold, Italic, Link, List, BlockQuote } = CKEDITOR;
    const textarea = document.getElementById('overview_content');

    ClassicEditor.create({
        attachTo: textarea,
        licenseKey: 'GPL',
        plugins: [Essentials, Paragraph, Heading, Bold, Italic, Link, List, BlockQuote],
        toolbar: ['heading', '|', 'bold', 'italic', 'link', '|',
                  'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
    }).then(editor => {
        // keep the textarea in sync so your AJAX submit sends the latest content
        editor.model.document.on('change:data', () => {
            editor.updateSourceElement();
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
        });
    }).catch(console.error);
})();
</script>