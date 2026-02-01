// Documents Page JavaScript with Monaco Editor
// ========== GLOBAL VARIABLES ==========
let selectedItem = { type: null, id: null };
let currentEditDocId = null;
let currentEditFileType = null;
let isEditFullscreen = false;
let isPreviewVisible = false;
let accessUsers = [];
let deleteTarget = { type: null, id: null };
let isFullscreen = false;

// Monaco Editor instances
let createEditor = null;
let editEditor = null;
let monacoLoaded = false;

// Get current folder ID from page
const currentFolderId = window.currentFolderId || null;
const editableTypes = ['txt', 'html', 'md', 'css', 'js', 'json', 'xml', 'py', 'cpp', 'cs', 'java', 'php', 'sql', 'yaml', 'sh'];
const previewableTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt', 'html', 'md'];
const executableLanguages = ['python', 'cpp', 'csharp', 'java', 'javascript', 'php'];

// Language mapping for Piston API
const pistonLanguages = {
    'python': { language: 'python', version: '3.10.0' },
    'javascript': { language: 'javascript', version: '18.15.0' },
    'cpp': { language: 'cpp', version: '10.2.0' },
    'csharp': { language: 'csharp', version: '6.12.0' },
    'java': { language: 'java', version: '15.0.2' },
    'php': { language: 'php', version: '8.2.3' }
};

// Monaco language mapping
const monacoLanguages = {
    'html': 'html',
    'css': 'css',
    'javascript': 'javascript',
    'typescript': 'typescript',
    'python': 'python',
    'cpp': 'cpp',
    'csharp': 'csharp',
    'java': 'java',
    'php': 'php',
    'json': 'json',
    'xml': 'xml',
    'sql': 'sql',
    'yaml': 'yaml',
    'markdown': 'markdown',
    'plaintext': 'plaintext',
    'shell': 'shell',
    'txt': 'plaintext',
    'md': 'markdown',
    'js': 'javascript',
    'ts': 'typescript',
    'py': 'python',
    'cs': 'csharp'
};

// File extension to language mapping
const extToLanguage = {
    'html': 'html',
    'css': 'css',
    'js': 'javascript',
    'ts': 'typescript',
    'py': 'python',
    'cpp': 'cpp',
    'cs': 'csharp',
    'java': 'java',
    'php': 'php',
    'json': 'json',
    'xml': 'xml',
    'sql': 'sql',
    'yaml': 'yaml',
    'yml': 'yaml',
    'md': 'markdown',
    'txt': 'plaintext',
    'sh': 'shell'
};

// ========== MONACO EDITOR INITIALIZATION ==========
function initMonaco(callback) {
    if (monacoLoaded && typeof monaco !== 'undefined') {
        if (callback) callback();
        return;
    }

    // Check if require is available
    if (typeof require === 'undefined' || typeof require.config === 'undefined') {
        console.error('Monaco loader not loaded. Retrying...');
        setTimeout(() => initMonaco(callback), 500);
        return;
    }

    require.config({ paths: { 'vs': 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs' }});

    // Set Monaco environment
    window.MonacoEnvironment = {
        getWorkerUrl: function(workerId, label) {
            return `data:text/javascript;charset=utf-8,${encodeURIComponent(
                `self.MonacoEnvironment = { baseUrl: 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/' };
                importScripts('https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs/base/worker/workerMain.js');`
            )}`;
        }
    };

    require(['vs/editor/editor.main'], function() {
        monacoLoaded = true;
        console.log('Monaco Editor loaded successfully');

        // Define custom dark theme with green text
        monaco.editor.defineTheme('custom-dark', {
            base: 'vs-dark',
            inherit: true,
            rules: [
                { token: '', foreground: '4EC9B0', fontStyle: 'bold' },
                { token: 'comment', foreground: '6A9955' },
                { token: 'keyword', foreground: '569CD6', fontStyle: 'bold' },
                { token: 'string', foreground: 'CE9178' },
                { token: 'number', foreground: 'B5CEA8' },
                { token: 'identifier', foreground: '9CDCFE' },
                { token: 'type', foreground: '4EC9B0' },
                { token: 'function', foreground: 'DCDCAA' },
            ],
            colors: {
                'editor.background': '#1e1e1e',
                'editor.foreground': '#4EC9B0',
                'editorCursor.foreground': '#00ff00',
                'editor.lineHighlightBackground': '#2a2a2a',
                'editorLineNumber.foreground': '#858585',
                'editor.selectionBackground': '#264f78',
                'editor.inactiveSelectionBackground': '#3a3d41'
            }
        });

        if (callback) callback();
    });
}

function createMonacoEditor(containerId, options = {}) {
    const container = document.getElementById(containerId);
    console.log('Creating Monaco editor in container:', containerId, container);

    if (!container) {
        console.error('Container not found:', containerId);
        return null;
    }

    // Ensure container has dimensions and is visible
    console.log('Container dimensions:', container.offsetWidth, container.offsetHeight);

    // Make sure container is interactive
    container.style.pointerEvents = 'auto';
    container.style.userSelect = 'text';

    const defaultOptions = {
        value: options.value || '',
        language: options.language || 'plaintext',
        theme: options.theme || 'custom-dark',
        fontSize: options.fontSize || 18,
        fontFamily: "'Consolas', 'Monaco', 'Courier New', monospace",
        fontWeight: '500',
        letterSpacing: 0.5,
        lineHeight: 24,
        automaticLayout: true,
        readOnly: false,
        minimap: { enabled: true },
        scrollBeyondLastLine: false,
        wordWrap: 'on',
        lineNumbers: 'on',
        renderWhitespace: 'selection',
        tabSize: 4,
        insertSpaces: true,
        autoIndent: 'full',
        formatOnPaste: true,
        formatOnType: true,
        suggestOnTriggerCharacters: true,
        quickSuggestions: true,
        acceptSuggestionOnEnter: 'on',
        snippetSuggestions: 'inline',
        folding: true,
        bracketPairColorization: { enabled: true },
        contextmenu: true,
        mouseWheelZoom: true,
        // Force LTR (left-to-right) for code
        domReadOnly: false,
        unicodeHighlight: {
            ambiguousCharacters: false
        }
    };

    try {
        const editor = monaco.editor.create(container, { ...defaultOptions, ...options });
        console.log('Editor created successfully:', editor);

        // Ensure editor is interactive
        editor.updateOptions({ readOnly: false });

        // Force LTR direction
        const editorDomNode = editor.getDomNode();
        if (editorDomNode) {
            editorDomNode.style.direction = 'ltr';
            editorDomNode.style.textAlign = 'left';

            // Find and force LTR on all text areas
            const textAreas = editorDomNode.querySelectorAll('textarea, .view-lines, .view-line');
            textAreas.forEach(el => {
                el.style.direction = 'ltr';
                el.style.textAlign = 'left';
            });
        }

        return editor;
    } catch (e) {
        console.error('Error creating Monaco editor:', e);
        return null;
    }
}

// ========== MODAL FUNCTIONS ==========

// Folder Modal
function openCreateFolderModal() {
    document.getElementById('create-folder-modal').classList.remove('hidden');
}

function closeCreateFolderModal() {
    document.getElementById('create-folder-modal').classList.add('hidden');
    document.getElementById('create-folder-form').reset();
}

// Create File Modal with Monaco
function openCreateFileModal() {
    const modal = document.getElementById('create-file-modal');
    modal.classList.remove('hidden');

    // Wait a bit for modal to be visible, then initialize Monaco
    setTimeout(function() {
        initMonaco(function() {
            const container = document.getElementById('monaco-create-editor');

            // Dispose old editor if exists
            if (createEditor) {
                createEditor.dispose();
                createEditor = null;
            }

            // Clear container
            if (container) {
                container.innerHTML = '';
            }

            // Create new editor
            createEditor = createMonacoEditor('monaco-create-editor', {
                language: 'plaintext',
                theme: 'custom-dark',
                value: ''
            });

            if (createEditor) {
                // Ctrl+S to save
                createEditor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.KeyS, function() {
                    document.querySelector('#create-file-form button[type="submit"]').click();
                });

                // Add click listener to ensure focus
                const container = document.getElementById('monaco-create-editor');
                if (container) {
                    container.addEventListener('click', function() {
                        if (createEditor) createEditor.focus();
                    });
                }

                // Force layout after creation
                setTimeout(() => {
                    createEditor.layout();
                    createEditor.focus();
                }, 100);
            }

            // Reset language selector
            const langSelect = document.getElementById('language-select');
            if (langSelect) langSelect.value = 'plaintext';
        });
    }, 100);
}

function closeCreateFileModal() {
    document.getElementById('create-file-modal').classList.add('hidden');
    document.getElementById('create-file-form').reset();

    // Reset Monaco editor
    if (createEditor) {
        createEditor.setValue('');
    }

    // Reset UI
    const previewPanel = document.getElementById('html-preview-panel');
    const outputContainer = document.getElementById('output-console-container');
    const runBtn = document.getElementById('run-code-btn');
    const previewBtn = document.getElementById('preview-html-btn');

    if (previewPanel) previewPanel.classList.add('hidden');
    if (outputContainer) outputContainer.classList.add('hidden');
    if (runBtn) runBtn.classList.add('hidden');
    if (previewBtn) previewBtn.classList.add('hidden');

    // Reset fullscreen
    if (isFullscreen) {
        toggleFullscreenModal();
    }
    isFullscreen = false;
}

// Upload Modal
function openUploadModal() {
    document.getElementById('upload-modal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('upload-modal').classList.add('hidden');
    document.getElementById('upload-form').reset();
    const fileNameEl = document.getElementById('file-name');
    if (fileNameEl && window.translations && window.translations.drag_drop) {
        fileNameEl.textContent = window.translations.drag_drop;
    }
}

// Preview Modal
function openPreviewModal() {
    document.getElementById('preview-modal').classList.remove('hidden');
}

function closePreviewModal() {
    document.getElementById('preview-modal').classList.add('hidden');
    document.getElementById('preview-content').innerHTML = '';
}

// Edit Modal with Monaco
function openEditModal() {
    const modal = document.getElementById('edit-modal');
    modal.classList.remove('hidden');

    setTimeout(function() {
        initMonaco(function() {
            const container = document.getElementById('monaco-edit-editor');

            // Dispose old editor if exists
            if (editEditor) {
                editEditor.dispose();
                editEditor = null;
            }

            // Clear container
            if (container) {
                container.innerHTML = '';
            }

            // Create new editor
            editEditor = createMonacoEditor('monaco-edit-editor', {
                language: 'plaintext',
                theme: 'vs-dark',
                value: ''
            });

            if (editEditor) {
                // Ctrl+S to save
                editEditor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.KeyS, function() {
                    saveEditedDocument();
                });

                // Add click listener to ensure focus
                const container = document.getElementById('monaco-edit-editor');
                if (container) {
                    container.addEventListener('click', function() {
                        if (editEditor) editEditor.focus();
                    });
                }

                // Force layout and focus
                setTimeout(() => {
                    editEditor.layout();
                    editEditor.focus();
                }, 100);
            }
        });
    }, 100);
}

function closeEditModal() {
    document.getElementById('edit-modal').classList.add('hidden');

    if (editEditor) {
        editEditor.setValue('');
    }

    currentEditDocId = null;
    currentEditFileType = null;
    isPreviewVisible = false;

    // Reset UI
    const previewPanel = document.getElementById('edit-preview-panel');
    const outputContainer = document.getElementById('edit-output-container');

    if (previewPanel) previewPanel.classList.add('hidden');
    if (outputContainer) outputContainer.classList.add('hidden');

    // Reset fullscreen
    if (isEditFullscreen) {
        toggleEditFullscreen();
    }
    isEditFullscreen = false;
}

// Delete Confirmation Modal
function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
    deleteTarget = { type: null, id: null };
}

// Access Modal
function openAccessModal() {
    if (!selectedItem.id || selectedItem.type !== 'folder') return;
    document.getElementById('access-modal').classList.remove('hidden');
    loadFolderAccess(selectedItem.id);
}

function closeAccessModal() {
    document.getElementById('access-modal').classList.add('hidden');
    accessUsers = [];
    document.getElementById('selected-users').innerHTML = '<button type="button" onclick="document.getElementById(\'user-search\').focus()" class="flex items-center justify-center w-10 h-10 border-2 border-dashed border-teal-400 rounded-full hover:border-[#00838f] transition"><i class="fa-solid fa-plus text-teal-400"></i></button>';
}

// ========== MONACO EDITOR FUNCTIONS ==========

function changeEditorLanguage(language) {
    if (!createEditor || !monacoLoaded) return;

    const monacoLang = monacoLanguages[language] || 'plaintext';
    monaco.editor.setModelLanguage(createEditor.getModel(), monacoLang);

    // Show/hide run button for executable languages
    const runBtn = document.getElementById('run-code-btn');
    const previewBtn = document.getElementById('preview-html-btn');
    const outputContainer = document.getElementById('output-console-container');

    if (executableLanguages.includes(language)) {
        if (runBtn) runBtn.classList.remove('hidden');
        if (outputContainer) outputContainer.classList.remove('hidden');
    } else {
        if (runBtn) runBtn.classList.add('hidden');
        if (outputContainer) outputContainer.classList.add('hidden');
    }

    // Show preview for HTML
    if (language === 'html') {
        if (previewBtn) previewBtn.classList.remove('hidden');
    } else {
        if (previewBtn) previewBtn.classList.add('hidden');
        const previewPanel = document.getElementById('html-preview-panel');
        if (previewPanel) previewPanel.classList.add('hidden');
    }

    // Set default content for some languages
    if (createEditor.getValue() === '') {
        setDefaultContent(language);
    }
}

function setDefaultContent(language) {
    const templates = {
        'html': `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
    </style>
</head>
<body>
    <h1>Hello World!</h1>

    <script>
        console.log('Page loaded!');
    </script>
</body>
</html>`,
        'python': `# Python Program
def main():
    print("Hello, World!")

if __name__ == "__main__":
    main()`,
        'javascript': `// JavaScript Program
function main() {
    console.log("Hello, World!");
}

main();`,
        'cpp': `#include <iostream>
using namespace std;

int main() {
    cout << "Hello, World!" << endl;
    return 0;
}`,
        'csharp': `using System;

class Program {
    static void Main(string[] args) {
        Console.WriteLine("Hello, World!");
    }
}`,
        'java': `public class Main {
    public static void main(String[] args) {
        System.out.println("Hello, World!");
    }
}`,
        'php': `<?php
echo "Hello, World!";
?>`,
        'markdown': `# Title

## Subtitle

This is a paragraph with **bold** and *italic* text.

- List item 1
- List item 2

[Link](https://example.com)
`
    };

    if (templates[language] && createEditor) {
        createEditor.setValue(templates[language]);
    }
}

function changeEditorTheme(theme) {
    if (monacoLoaded) {
        monaco.editor.setTheme(theme);
    }
}

function changeEditorFontSize(size) {
    const label = document.getElementById('font-size-label');
    if (label) label.textContent = size + 'px';
    if (createEditor) {
        createEditor.updateOptions({ fontSize: parseInt(size) });
    }
    if (editEditor) {
        editEditor.updateOptions({ fontSize: parseInt(size) });
    }
}

function formatCode() {
    if (createEditor) {
        createEditor.getAction('editor.action.formatDocument').run();
    }
}

function copyCode() {
    if (createEditor) {
        navigator.clipboard.writeText(createEditor.getValue());
        alert('Code copied to clipboard!');
    }
}

function changeEditLanguage(language) {
    if (!editEditor || !monacoLoaded) return;

    const monacoLang = monacoLanguages[language] || 'plaintext';
    monaco.editor.setModelLanguage(editEditor.getModel(), monacoLang);
    currentEditFileType = language;

    // Show/hide run button
    const runBtn = document.getElementById('edit-run-btn');
    const previewBtn = document.getElementById('toggle-edit-preview-btn');
    const outputContainer = document.getElementById('edit-output-container');

    if (executableLanguages.includes(language)) {
        if (runBtn) runBtn.classList.remove('hidden');
        if (outputContainer) outputContainer.classList.remove('hidden');
    } else {
        if (runBtn) runBtn.classList.add('hidden');
        if (outputContainer) outputContainer.classList.add('hidden');
    }

    // Show preview for HTML/MD
    if (language === 'html' || language === 'markdown') {
        if (previewBtn) previewBtn.classList.remove('hidden');
    } else {
        if (previewBtn) previewBtn.classList.add('hidden');
        const previewPanel = document.getElementById('edit-preview-panel');
        if (previewPanel) previewPanel.classList.add('hidden');
    }
}

// ========== CODE EXECUTION (Piston API) ==========

async function runCode() {
    const language = document.getElementById('language-select').value;
    const code = createEditor ? createEditor.getValue() : '';

    if (!code.trim()) {
        showOutput('No code to run!', 'error');
        return;
    }

    const pistonLang = pistonLanguages[language];
    if (!pistonLang) {
        showOutput(`Language "${language}" is not supported for execution.`, 'error');
        return;
    }

    showOutput('Running...', 'info');

    try {
        const response = await fetch(`${window.pistonAPI}/execute`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                language: pistonLang.language,
                version: pistonLang.version,
                files: [{ content: code }]
            })
        });

        const result = await response.json();

        if (result.run) {
            const output = result.run.output || result.run.stdout || '';
            const stderr = result.run.stderr || '';

            if (stderr) {
                showOutput(stderr, 'error');
            } else if (output) {
                showOutput(output, 'success');
            } else {
                showOutput('Program executed with no output.', 'info');
            }
        } else if (result.message) {
            showOutput(result.message, 'error');
        }
    } catch (error) {
        showOutput('Error executing code: ' + error.message, 'error');
    }
}

async function runEditCode() {
    const language = document.getElementById('edit-language-select').value;
    const code = editEditor ? editEditor.getValue() : '';

    if (!code.trim()) {
        showEditOutput('No code to run!', 'error');
        return;
    }

    const pistonLang = pistonLanguages[language];
    if (!pistonLang) {
        showEditOutput(`Language "${language}" is not supported for execution.`, 'error');
        return;
    }

    showEditOutput('Running...', 'info');

    try {
        const response = await fetch(`${window.pistonAPI}/execute`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                language: pistonLang.language,
                version: pistonLang.version,
                files: [{ content: code }]
            })
        });

        const result = await response.json();

        if (result.run) {
            const output = result.run.output || result.run.stdout || '';
            const stderr = result.run.stderr || '';

            if (stderr) {
                showEditOutput(stderr, 'error');
            } else if (output) {
                showEditOutput(output, 'success');
            } else {
                showEditOutput('Program executed with no output.', 'info');
            }
        } else if (result.message) {
            showEditOutput(result.message, 'error');
        }
    } catch (error) {
        showEditOutput('Error executing code: ' + error.message, 'error');
    }
}

function showOutput(message, type = 'info') {
    const outputConsole = document.getElementById('output-console');
    if (!outputConsole) return;
    const className = type === 'error' ? 'error' : (type === 'success' ? 'success' : '');
    outputConsole.innerHTML = `<pre class="${className}">${escapeHtml(message)}</pre>`;
}

function showEditOutput(message, type = 'info') {
    const outputConsole = document.getElementById('edit-output-console');
    if (!outputConsole) return;
    const className = type === 'error' ? 'error' : (type === 'success' ? 'success' : '');
    outputConsole.innerHTML = `<pre class="${className}">${escapeHtml(message)}</pre>`;
}

function clearOutput() {
    const outputConsole = document.getElementById('output-console');
    if (outputConsole) outputConsole.innerHTML = '<span class="text-gray-500">// Output will appear here...</span>';
}

function clearEditOutput() {
    const outputConsole = document.getElementById('edit-output-console');
    if (outputConsole) outputConsole.innerHTML = '<span class="text-gray-500">// Output will appear here...</span>';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ========== HTML PREVIEW ==========

function toggleHTMLPreview() {
    const previewPanel = document.getElementById('html-preview-panel');
    const btnText = document.getElementById('preview-btn-text');

    if (!previewPanel) return;

    if (previewPanel.classList.contains('hidden')) {
        previewPanel.classList.remove('hidden');
        if (btnText) btnText.textContent = 'Hide Preview';
        refreshHTMLPreview();
    } else {
        previewPanel.classList.add('hidden');
        if (btnText) btnText.textContent = 'Show Preview';
    }
}

function refreshHTMLPreview() {
    const content = createEditor ? createEditor.getValue() : '';
    const iframe = document.getElementById('html-preview-iframe');
    if (!iframe) return;

    const doc = iframe.contentDocument || iframe.contentWindow.document;
    doc.open();
    doc.write(content);
    doc.close();
}

function toggleEditPreview() {
    const previewPanel = document.getElementById('edit-preview-panel');
    const btnText = document.getElementById('edit-preview-btn-text');

    if (!previewPanel) return;

    isPreviewVisible = !isPreviewVisible;

    if (isPreviewVisible) {
        previewPanel.classList.remove('hidden');
        if (btnText) btnText.textContent = 'Hide';
        refreshEditPreview();
    } else {
        previewPanel.classList.add('hidden');
        if (btnText) btnText.textContent = 'Preview';
    }
}

function refreshEditPreview() {
    const content = editEditor ? editEditor.getValue() : '';

    if (currentEditFileType === 'html') {
        const iframe = document.getElementById('edit-preview-iframe');
        if (iframe) {
            const doc = iframe.contentDocument || iframe.contentWindow.document;
            doc.open();
            doc.write(content);
            doc.close();
        }
    } else if (currentEditFileType === 'markdown' || currentEditFileType === 'md') {
        const previewContent = document.getElementById('edit-preview-content');
        if (previewContent) {
            previewContent.innerHTML = `<div class="prose prose-sm max-w-none p-4">${convertMarkdownToHTML(content)}</div>`;
        }
    }
}

function convertMarkdownToHTML(markdown) {
    return markdown
        .replace(/^### (.*$)/gim, '<h3>$1</h3>')
        .replace(/^## (.*$)/gim, '<h2>$1</h2>')
        .replace(/^# (.*$)/gim, '<h1>$1</h1>')
        .replace(/\*\*(.*?)\*\*/gim, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/gim, '<em>$1</em>')
        .replace(/\[(.*?)\]\((.*?)\)/gim, '<a href="$2">$1</a>')
        .replace(/^\- (.*$)/gim, '<li>$1</li>')
        .replace(/```([\s\S]*?)```/gim, '<pre><code>$1</code></pre>')
        .replace(/`([^`]+)`/gim, '<code>$1</code>')
        .replace(/\n\n/g, '</p><p>')
        .replace(/\n/g, '<br>');
}

// ========== FULLSCREEN FUNCTIONS ==========

function toggleFullscreenModal() {
    const modalContent = document.getElementById('create-file-modal-content');
    const fullscreenIcon = document.getElementById('fullscreen-icon');

    if (!modalContent || !fullscreenIcon) return;

    isFullscreen = !isFullscreen;

    if (isFullscreen) {
        modalContent.style.inset = '0';
        modalContent.classList.remove('rounded-xl');
        fullscreenIcon.classList.remove('fa-expand');
        fullscreenIcon.classList.add('fa-compress');
    } else {
        modalContent.style.inset = '1rem';
        modalContent.classList.add('rounded-xl');
        fullscreenIcon.classList.remove('fa-compress');
        fullscreenIcon.classList.add('fa-expand');
    }

    // Resize Monaco editor and refocus
    if (createEditor) {
        setTimeout(() => {
            createEditor.layout();
            createEditor.focus();
        }, 100);
    }
}

function toggleEditFullscreen() {
    const modalContent = document.getElementById('edit-modal-content');
    const fullscreenIcon = document.getElementById('edit-fullscreen-icon');

    if (!modalContent || !fullscreenIcon) return;

    isEditFullscreen = !isEditFullscreen;

    if (isEditFullscreen) {
        modalContent.style.inset = '0';
        modalContent.classList.remove('rounded-xl');
        fullscreenIcon.classList.remove('fa-expand');
        fullscreenIcon.classList.add('fa-compress');
    } else {
        modalContent.style.inset = '1rem';
        modalContent.classList.add('rounded-xl');
        fullscreenIcon.classList.remove('fa-compress');
        fullscreenIcon.classList.add('fa-expand');
    }

    // Resize Monaco editor and refocus
    if (editEditor) {
        setTimeout(() => {
            editEditor.layout();
            editEditor.focus();
        }, 100);
    }
}

function changeEditTheme(theme) {
    if (monacoLoaded) {
        monaco.editor.setTheme(theme);
    }
}

// ========== ITEM SELECTION & DETAILS ==========

function selectItem(type, id) {
    document.querySelectorAll('.folder-card').forEach(card => {
        card.querySelector('div').classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
    });

    const card = document.querySelector(`.folder-card[data-type="${type}"][data-id="${id}"]`);
    if (card) {
        card.querySelector('div').classList.add('border-[#00838f]', 'bg-[#00838f]/5');
    }

    selectedItem = { type, id };
    loadItemDetails(type, id);
}

async function loadItemDetails(type, id) {
    const sidebarDefault = document.getElementById('sidebar-default');
    const sidebarFolder = document.getElementById('sidebar-folder');
    const sidebarDocument = document.getElementById('sidebar-document');

    // Hide all sidebars first
    if (sidebarDefault) sidebarDefault.classList.add('hidden');
    if (sidebarFolder) sidebarFolder.classList.add('hidden');
    if (sidebarDocument) sidebarDocument.classList.add('hidden');

    if (type === 'folder') {
        try {
            const response = await fetch(`/dashboard/folders/${id}/details`);
            const data = await response.json();
            if (data.success) {
                const f = data.folder;
                const nameEl = document.getElementById('folder-name-preview');
                const descEl = document.getElementById('folder-description-preview');
                const filesEl = document.getElementById('folder-files-count');
                const sizeEl = document.getElementById('folder-size');
                const createdByEl = document.getElementById('folder-created-by');
                const createdAtEl = document.getElementById('folder-created-at');
                const colorEl = document.getElementById('folder-color-preview');

                if (nameEl) nameEl.textContent = f.name;
                if (descEl) descEl.textContent = f.description || 'No description';
                if (filesEl) filesEl.textContent = f.total_files + ' files';
                if (sizeEl) sizeEl.textContent = f.formatted_size;
                if (createdByEl) createdByEl.textContent = f.created_by;
                if (createdAtEl) createdAtEl.textContent = f.created_at;
                if (colorEl) colorEl.style.backgroundColor = f.color;

                if (sidebarFolder) sidebarFolder.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Error loading folder details:', error);
            if (sidebarDefault) sidebarDefault.classList.remove('hidden');
        }
    } else if (type === 'document') {
        try {
            const response = await fetch(`/dashboard/documents/${id}/details`);
            const data = await response.json();
            if (data.success) {
                const d = data.document;
                const nameEl = document.getElementById('document-name-preview');
                const byEl = document.getElementById('document-uploaded-by');
                const atEl = document.getElementById('document-uploaded-at');
                const sizeEl = document.getElementById('document-size');
                const typeEl = document.getElementById('document-type');
                const editBtn = document.getElementById('edit-btn');

                if (nameEl) nameEl.textContent = d.file_name;
                if (byEl) byEl.textContent = d.uploaded_by;
                if (atEl) atEl.textContent = d.created_at;
                if (sizeEl) sizeEl.textContent = d.file_size;
                if (typeEl) typeEl.textContent = d.file_type.toUpperCase();

                if (editBtn) {
                    if (editableTypes.includes(d.file_type.toLowerCase())) {
                        editBtn.classList.remove('hidden');
                    } else {
                        editBtn.classList.add('hidden');
                    }
                }

                if (sidebarDocument) sidebarDocument.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Error loading document details:', error);
            if (sidebarDefault) sidebarDefault.classList.remove('hidden');
        }
    }
}

// ========== DOCUMENT OPERATIONS ==========

async function openDocument(id) {
    try {
        const response = await fetch(`/dashboard/documents/${id}/details`);
        const data = await response.json();

        if (data.success) {
            const doc = data.document;

            if (editableTypes.includes(doc.file_type.toLowerCase())) {
                editDocument(id);
            } else if (previewableTypes.includes(doc.file_type.toLowerCase())) {
                previewDocument(id);
            } else {
                downloadDocument(id);
            }
        }
    } catch (error) {
        console.error('Error opening document:', error);
    }
}

// Helper functions for sidebar buttons
function editSelectedDocument() {
    if (selectedItem.type === 'document' && selectedItem.id) {
        editDocument(selectedItem.id);
    }
}

function previewSelectedDocument() {
    if (selectedItem.type === 'document' && selectedItem.id) {
        previewDocument(selectedItem.id);
    }
}

function deleteSelectedDocument() {
    if (selectedItem.type === 'document' && selectedItem.id) {
        showDeleteModal('document', selectedItem.id);
    }
}

function deleteSelectedFolder() {
    if (selectedItem.type === 'folder' && selectedItem.id) {
        showDeleteModal('folder', selectedItem.id);
    }
}

function downloadSelectedFolder() {
    if (selectedItem.type === 'folder' && selectedItem.id) {
        window.location.href = `/dashboard/folders/${selectedItem.id}/download`;
    }
}

async function editDocument(id) {
    currentEditDocId = id;

    try {
        const [detailsRes, contentRes] = await Promise.all([
            fetch(`/dashboard/documents/${id}/details`),
            fetch(`/dashboard/documents/${id}/content`)
        ]);

        const details = await detailsRes.json();
        const contentData = await contentRes.json();

        if (details.success && contentData.success) {
            const doc = details.document;
            currentEditFileType = extToLanguage[doc.file_type.toLowerCase()] || 'plaintext';

            const fileNameEl = document.getElementById('edit-file-name');
            if (fileNameEl) fileNameEl.textContent = doc.file_name;

            // Set language selector
            const langSelect = document.getElementById('edit-language-select');
            if (langSelect) {
                langSelect.value = currentEditFileType;
            }

            openEditModal();

            // Wait for Monaco to initialize then set content
            setTimeout(() => {
                if (editEditor) {
                    editEditor.setValue(contentData.content || '');
                    changeEditLanguage(currentEditFileType);
                }
            }, 200);
        }
    } catch (error) {
        console.error('Error loading document for edit:', error);
    }
}

async function previewDocument(id) {
    try {
        const response = await fetch(`/dashboard/documents/${id}/details`);
        const data = await response.json();

        if (data.success) {
            const doc = data.document;
            const titleEl = document.getElementById('preview-title');
            if (titleEl) titleEl.textContent = doc.file_name;

            const previewContent = document.getElementById('preview-content');
            if (!previewContent) return;

            const fileType = doc.file_type.toLowerCase();

            if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(fileType)) {
                previewContent.innerHTML = `<img src="/dashboard/documents/${id}/preview" class="max-w-full mx-auto" alt="${doc.file_name}">`;
            } else if (fileType === 'pdf') {
                previewContent.innerHTML = `<iframe src="/dashboard/documents/${id}/preview" class="w-full h-[70vh]"></iframe>`;
            } else if (['txt', 'html', 'md'].includes(fileType)) {
                const contentRes = await fetch(`/dashboard/documents/${id}/content`);
                const contentData = await contentRes.json();
                if (contentData.success) {
                    if (fileType === 'html') {
                        previewContent.innerHTML = `<iframe srcdoc="${escapeHtml(contentData.content)}" class="w-full h-[70vh]"></iframe>`;
                    } else if (fileType === 'md') {
                        previewContent.innerHTML = `<div class="prose max-w-none">${convertMarkdownToHTML(contentData.content)}</div>`;
                    } else {
                        previewContent.innerHTML = `<pre class="bg-gray-100 p-4 rounded-lg overflow-auto">${escapeHtml(contentData.content)}</pre>`;
                    }
                }
            }

            openPreviewModal();
        }
    } catch (error) {
        console.error('Error previewing document:', error);
    }
}

async function saveEditedDocument() {
    if (!currentEditDocId || !editEditor) return;

    const content = editEditor.getValue();
    const btn = document.querySelector('#edit-modal button[onclick="saveEditedDocument()"]');
    if (!btn) return;

    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

    try {
        const response = await fetch(`/dashboard/documents/${currentEditDocId}/save`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ content })
        });

        const data = await response.json();

        if (data.success) {
            closeEditModal();
            if (window.translations && window.translations.save_success) {
                alert(window.translations.save_success);
            }
        } else {
            alert(data.message || 'Error saving document');
        }
    } catch (error) {
        console.error('Error saving document:', error);
        alert('Error saving document');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function downloadDocument(id) {
    window.location.href = `/dashboard/documents/${id}/download`;
}

// ========== DELETE OPERATIONS ==========

function showDeleteModal(type, id) {
    deleteTarget = { type, id };

    const titleEl = document.getElementById('delete-modal-title');
    const msgEl = document.getElementById('delete-modal-message');

    if (type === 'folder') {
        if (titleEl) titleEl.textContent = window.translations?.confirm_delete_folder || 'Delete Folder';
        if (msgEl) msgEl.textContent = window.translations?.folder_delete_warning || 'Are you sure?';
    } else {
        if (titleEl) titleEl.textContent = window.translations?.confirm_delete_file || 'Delete File';
        if (msgEl) msgEl.textContent = window.translations?.file_delete_warning || 'Are you sure?';
    }

    document.getElementById('delete-modal').classList.remove('hidden');
}

async function confirmDelete() {
    if (!deleteTarget.type || !deleteTarget.id) {
        closeDeleteModal();
        return;
    }

    const btn = document.querySelector('#delete-modal button[onclick="confirmDelete()"]');
    if (!btn) return;

    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

    try {
        const url = deleteTarget.type === 'folder'
            ? `/dashboard/folders/${deleteTarget.id}`
            : `/dashboard/documents/${deleteTarget.id}`;

        const response = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success) {
            closeDeleteModal();
            location.reload();
        } else {
            alert(data.message || 'Error deleting');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error deleting');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

// ========== FOLDER NAVIGATION ==========

function loadFolder(folderId) {
    window.location.href = `${window.routes.documents}?folder=${folderId}`;
}

// ========== CONTEXT MENUS ==========

function showFolderMenu(folderId) {
    selectItem('folder', folderId);
    // You can add a context menu here if needed
    // For now, just select the folder
}

function showDocumentMenu(documentId) {
    selectItem('document', documentId);
    // You can add a context menu here if needed
    // For now, just select the document
}

// ========== FOLDER ACCESS ==========

async function loadFolderAccess(folderId) {
    try {
        const response = await fetch(`/dashboard/folders/${folderId}/access`);
        const data = await response.json();

        if (data.success) {
            accessUsers = data.users || [];
            renderAccessUsers();
        }
    } catch (error) {
        console.error('Error loading folder access:', error);
    }
}

function renderAccessUsers() {
    const container = document.getElementById('selected-users');
    if (!container) return;

    let html = accessUsers.map(user => `
        <div class="relative group">
            <img src="${user.avatar || '/images/default-avatar.png'}"
                 alt="${user.name}"
                 class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
            <button type="button"
                    onclick="removeAccessUser(${user.id})"
                    class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white rounded-full text-xs hidden group-hover:flex items-center justify-center">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
    `).join('');

    html += `<button type="button" onclick="document.getElementById('user-search').focus()" class="flex items-center justify-center w-10 h-10 border-2 border-dashed border-teal-400 rounded-full hover:border-[#00838f] transition"><i class="fa-solid fa-plus text-teal-400"></i></button>`;

    container.innerHTML = html;
}

function removeAccessUser(userId) {
    accessUsers = accessUsers.filter(u => u.id !== userId);
    renderAccessUsers();
}

async function saveAccess() {
    if (!selectedItem.id || selectedItem.type !== 'folder') return;

    try {
        const response = await fetch(`/dashboard/folders/${selectedItem.id}/access`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                users: accessUsers.map(u => ({
                    user_id: u.user_id || u.id,
                    permission: u.permission || 'view'
                }))
            })
        });

        const data = await response.json();

        if (data.success) {
            closeAccessModal();
            alert('Access updated successfully!');
        } else {
            alert(data.message || 'Error updating access');
        }
    } catch (error) {
        console.error('Error saving access:', error);
        alert('Error updating access');
    }
}

// User search for access modal
let searchTimeout = null;

function setupUserSearch() {
    const searchInput = document.getElementById('user-search');
    const resultsContainer = document.getElementById('user-search-results');

    if (!searchInput || !resultsContainer) return;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            resultsContainer.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(async () => {
            try {
                const response = await fetch(`/dashboard/users/search?q=${encodeURIComponent(query)}`);
                const data = await response.json();

                if (data.success && data.users.length > 0) {
                    resultsContainer.innerHTML = data.users.map(user => `
                        <div class="px-4 py-2 hover:bg-gray-50 cursor-pointer flex items-center gap-3"
                             onclick="addAccessUser(${JSON.stringify(user).replace(/"/g, '&quot;')})">
                            <img src="${user.avatar || '/images/default-avatar.png'}"
                                 alt="${user.name}"
                                 class="w-8 h-8 rounded-full">
                            <div>
                                <div class="text-sm font-semibold text-gray-800">${user.name}</div>
                                <div class="text-xs text-gray-500">${user.email}</div>
                            </div>
                        </div>
                    `).join('');
                    resultsContainer.classList.remove('hidden');
                } else {
                    resultsContainer.innerHTML = '<div class="px-4 py-2 text-sm text-gray-500">No users found</div>';
                    resultsContainer.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error searching users:', error);
            }
        }, 300);
    });
}

function addAccessUser(user) {
    // Check if user already added
    if (accessUsers.find(u => u.user_id === user.id || u.id === user.id)) {
        return;
    }

    accessUsers.push({
        user_id: user.id,
        id: user.id,
        name: user.name,
        email: user.email,
        avatar: user.avatar,
        permission: 'view'
    });

    renderAccessUsers();

    // Clear search
    const searchInput = document.getElementById('user-search');
    const resultsContainer = document.getElementById('user-search-results');
    if (searchInput) searchInput.value = '';
    if (resultsContainer) resultsContainer.classList.add('hidden');
}

// ========== FILE ICON HELPER ==========

function getFileIconSvg(fileType) {
    const icons = {
        'pdf': '<i class="fa-solid fa-file-pdf text-red-500 text-4xl"></i>',
        'doc': '<i class="fa-solid fa-file-word text-blue-500 text-4xl"></i>',
        'docx': '<i class="fa-solid fa-file-word text-blue-500 text-4xl"></i>',
        'xls': '<i class="fa-solid fa-file-excel text-green-500 text-4xl"></i>',
        'xlsx': '<i class="fa-solid fa-file-excel text-green-500 text-4xl"></i>',
        'ppt': '<i class="fa-solid fa-file-powerpoint text-orange-500 text-4xl"></i>',
        'pptx': '<i class="fa-solid fa-file-powerpoint text-orange-500 text-4xl"></i>',
        'jpg': '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        'jpeg': '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        'png': '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        'gif': '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        'txt': '<i class="fa-solid fa-file-lines text-gray-500 text-4xl"></i>',
        'html': '<i class="fa-brands fa-html5 text-orange-600 text-4xl"></i>',
        'css': '<i class="fa-brands fa-css3 text-blue-600 text-4xl"></i>',
        'js': '<i class="fa-brands fa-js text-yellow-500 text-4xl"></i>',
        'py': '<i class="fa-brands fa-python text-blue-500 text-4xl"></i>',
        'php': '<i class="fa-brands fa-php text-indigo-600 text-4xl"></i>',
        'md': '<i class="fa-brands fa-markdown text-gray-700 text-4xl"></i>',
        'json': '<i class="fa-solid fa-file-code text-yellow-600 text-4xl"></i>',
        'xml': '<i class="fa-solid fa-file-code text-green-600 text-4xl"></i>',
        'zip': '<i class="fa-solid fa-file-zipper text-yellow-600 text-4xl"></i>',
        'rar': '<i class="fa-solid fa-file-zipper text-purple-600 text-4xl"></i>'
    };

    return icons[fileType.toLowerCase()] || '<i class="fa-solid fa-file text-gray-400 text-4xl"></i>';
}

// ========== EVENT LISTENERS ==========

document.addEventListener('DOMContentLoaded', function() {
    // File input handling for upload
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    const fileName = document.getElementById('file-name');

    if (dropZone && fileInput) {
        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-[#00838f]', 'bg-[#00838f]/5');
        });
        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
        });
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                if (fileName) fileName.textContent = e.dataTransfer.files[0].name;
            }
        });
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length && fileName) {
                fileName.textContent = fileInput.files[0].name;
            }
        });
    }

    // Color selection for folders
    document.querySelectorAll('input[name="color"]').forEach(input => {
        input.addEventListener('change', function() {
            document.querySelectorAll('input[name="color"]').forEach(i => {
                i.nextElementSibling.classList.remove('ring-2');
            });
            this.nextElementSibling.classList.add('ring-2');
        });
    });

    // ESC key to exit fullscreen
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (isFullscreen) toggleFullscreenModal();
            if (isEditFullscreen) toggleEditFullscreen();
        }
    });

    // Create Folder Form
    const createFolderForm = document.getElementById('create-folder-form');
    if (createFolderForm) {
        createFolderForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                const response = await fetch(window.routes.foldersStore, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });

                const data = await response.json();
                if (data.success) {
                    closeCreateFolderModal();
                    location.reload();
                } else {
                    alert(data.message || 'Error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error creating folder');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    // Upload Form
    const uploadForm = document.getElementById('upload-form');
    if (uploadForm) {
        uploadForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const btn = document.getElementById('upload-btn');

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                const response = await fetch(window.routes.documentsUpload, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': window.csrfToken,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    closeUploadModal();
                    location.reload();
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Error:', error);
            } finally {
                btn.disabled = false;
                btn.innerHTML = (window.translations && window.translations.upload) || 'Upload';
            }
        });
    }

    // Create File Form with Monaco
    const createFileForm = document.getElementById('create-file-form');
    if (createFileForm) {
        createFileForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            const langSelect = document.getElementById('language-select');
            const selectedType = langSelect ? langSelect.value : 'plaintext';
            const content = createEditor ? createEditor.getValue() : '';
            const fileNameInput = document.getElementById('file-name-input');
            const fileNameValue = fileNameInput ? fileNameInput.value : 'untitled';

            // Map Monaco language to file extension
            const langToExt = {
                'html': 'html',
                'css': 'css',
                'javascript': 'js',
                'typescript': 'ts',
                'python': 'py',
                'cpp': 'cpp',
                'csharp': 'cs',
                'java': 'java',
                'php': 'php',
                'json': 'json',
                'xml': 'xml',
                'sql': 'sql',
                'yaml': 'yaml',
                'markdown': 'md',
                'plaintext': 'txt',
                'shell': 'sh'
            };

            const fileType = langToExt[selectedType] || 'txt';

            const formData = new FormData();
            formData.append('_token', window.csrfToken);
            formData.append('name', fileNameValue);
            formData.append('type', fileType);
            formData.append('content', content);

            const folderIdInput = this.querySelector('input[name="folder_id"]');
            if (folderIdInput && folderIdInput.value) {
                formData.append('folder_id', folderIdInput.value);
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                const response = await fetch(window.routes.documentsCreate, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });

                const data = await response.json();
                if (data.success) {
                    closeCreateFileModal();
                    location.reload();
                } else {
                    alert(data.message || 'Error creating file');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error creating file');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    // Close modals when clicking outside (on backdrop)
    const createFileModal = document.getElementById('create-file-modal');
    const editModal = document.getElementById('edit-modal');

    if (createFileModal) {
        createFileModal.addEventListener('click', function(e) {
            // Only close if clicking directly on the modal container (backdrop)
            if (e.target === createFileModal) {
                closeCreateFileModal();
            }
        });
    }

    if (editModal) {
        editModal.addEventListener('click', function(e) {
            // Only close if clicking directly on the modal container (backdrop)
            if (e.target === editModal) {
                closeEditModal();
            }
        });
    }

    // Setup user search for access modal
    setupUserSearch();
});
