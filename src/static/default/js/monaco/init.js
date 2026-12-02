/**
 * Monaco Editor Setup for Smarty Templates
 */

(function(window) {
    'use strict';

    window.initCodeEditor = function(containerSelector, textareaSelector, options = {}) {
        const container = document.querySelector(containerSelector);
        const textarea = document.querySelector(textareaSelector);
        
        if (!container || !textarea) {
            console.error('Monaco Editor: Container or textarea not found');
            return null;
        }

        // Check if Monaco is loaded
        if (typeof monaco === 'undefined') {
            console.log('Monaco not loaded, waiting...');
            setTimeout(() => window.initCodeEditor(containerSelector, textareaSelector, options), 500);
            return null;
        }

        try {
            const editor = monaco.editor.create(container, {
                value: textarea.value,
                language: 'html',
                theme: 'vs-light',
                lineNumbers: 'on',
                minimap: { enabled: false },
                automaticLayout: true,
                wordWrap: 'on',
                tabSize: 4,
                insertSpaces: true,
                scrollBeyondLastLine: false,
                lineNumbersMinChars: 3,
                fontSize: 13,
                fontFamily: "'Monaco', 'Menlo', 'Ubuntu Mono', 'Courier New', monospace",
            });

            // Define Smarty language
            monaco.languages.register({ id: 'smarty' });
            monaco.languages.setMonarchTokensProvider('smarty', {
                tokenizer: {
                    root: [
                        [/\{[$#][a-zA-Z_][\w.]*\}/, 'variable'],
                        [/\{[a-z]+\b[^}]*\}/, 'keyword'],
                        [/<[a-z][^>]*>/, 'tag'],
                        [/"[^"]*"/, 'string'],
                        [/'[^']*'/, 'string'],
                    ]
                }
            });

            // Sync to hidden textarea on change
            editor.onDidChangeModelContent(() => {
                textarea.value = editor.getValue();
            });

            // Sync on form submit
            const form = textarea.closest('form');
            if (form) {
                form.addEventListener('submit', () => {
                    textarea.value = editor.getValue();
                });
            }

            console.log('Monaco Editor initialized successfully');

            return {
                getValue: () => editor.getValue(),
                setValue: (val) => editor.setValue(val),
                focus: () => editor.focus(),
                element: editor
            };

        } catch (e) {
            console.error('Monaco initialization failed:', e);
            return setupFallback(container, textarea);
        }
    };

    function setupFallback(container, textarea) {
        const wrapper = document.createElement('div');
        wrapper.style.cssText = 'border: 1px solid #ddd; border-radius: 4px; overflow: hidden; display: flex;';
        
        const lineNumbers = document.createElement('div');
        lineNumbers.style.cssText = `
            background: #f5f5f5;
            color: #999;
            padding: 10px 8px;
            text-align: right;
            user-select: none;
            border-right: 1px solid #e0e0e0;
            line-height: 1.6;
            min-width: 50px;
            overflow: hidden;
        `;
        lineNumbers.setAttribute('aria-hidden', 'true');
        
        const editor = document.createElement('textarea');
        editor.value = textarea.value;
        editor.style.cssText = `
            flex: 1;
            padding: 10px;
            border: none;
            font-family: 'Monaco', 'Menlo', monospace;
            font-size: 13px;
            line-height: 1.6;
            resize: vertical;
            overflow: auto;
            white-space: pre;
        `;
        
        wrapper.appendChild(lineNumbers);
        wrapper.appendChild(editor);
        container.appendChild(wrapper);
        textarea.style.display = 'none';

        const updateLines = () => {
            const lines = editor.value.split('\n').length;
            lineNumbers.textContent = Array.from({length: lines}, (_, i) => i + 1).join('\n');
        };

        editor.addEventListener('input', () => {
            textarea.value = editor.value;
            updateLines();
        });

        editor.addEventListener('scroll', () => {
            lineNumbers.scrollTop = editor.scrollTop;
        });

        updateLines();

        return {
            getValue: () => editor.value,
            setValue: (val) => { editor.value = val; updateLines(); },
            focus: () => editor.focus(),
            element: editor
        };
    }

})(window);

