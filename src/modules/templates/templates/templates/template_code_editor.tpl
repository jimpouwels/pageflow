{$code_editor}

<!-- ACE Editor -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.2/ace.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.2/ext-language_tools.min.js" defer></script>

<!-- Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeEditors = document.querySelectorAll('textarea.code_editor');
    codeEditors.forEach(textarea => {
        const editorId = textarea.id + '_editor';
        const container = document.createElement('div');
        container.id = editorId;
        container.style.height = '400px';
        container.style.border = '1px solid #ddd';
        container.style.borderRadius = '4px';
        
        textarea.parentNode.insertBefore(container, textarea);
        textarea.style.display = 'none';

        // Wait for ACE to load
        setTimeout(() => {
            if (typeof ace !== 'undefined') {
                const editor = ace.edit(editorId);
                editor.setTheme('ace/theme/textmate');
                editor.session.setMode('ace/mode/smarty');
                editor.setValue(textarea.value);
                editor.setFontSize(13);
                editor.setShowPrintMargin(false);
                editor.session.setUseWrapMode(true);
                editor.session.setTabSize(4);

                // Enable autocomplete
                editor.setOptions({
                    enableBasicAutocompletion: true,
                    enableLiveAutocompletion: true,
                    enableSnippets: true
                });

                // Sync to hidden textarea on change
                editor.session.on('change', function() {
                    textarea.value = editor.getValue();
                });

                // Sync on form submit
                const form = textarea.closest('form');
                if (form) {
                    form.addEventListener('submit', function() {
                        textarea.value = editor.getValue();
                    });
                }
            }
        }, 100);
    });
});
</script>