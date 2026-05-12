// File Manager Page JavaScript with Monaco Editor
// ========== GLOBAL VARIABLES ==========
let selectedItem = { type: null, id: null };
let currentEditDocId = null;
let currentEditFileType = null;
let isEditFullscreen = false;
let isPreviewVisible = false;
let accessUsers = [];
let deleteTarget = { type: null, id: null };
let isFullscreen = false;
let contextMenuState = { scope: "grid", type: null, id: null };
let loadItemDetailsRequestId = 0;

// Monaco Editor instances
let createEditor = null;
let editEditor = null;
let monacoLoaded = false;

// Modal elements
const createFileModal = document.getElementById("create-file-modal");
const createFileForm = document.getElementById("create-file-form");
const createFileSubmitBtn = document.getElementById("create-file-submit-btn");
const editModal = document.getElementById("edit-modal");

// Get current folder ID from page
const currentFolderId = window.currentFolderId || null;
const editableTypes = [
    "txt",
    "html",
    "md",
    "css",
    "js",
    "json",
    "xml",
    "py",
    "cpp",
    "cs",
    "java",
    "php",
    "sql",
    "yaml",
    "sh",
];
const previewableTypes = [
    "pdf",
    "jpg",
    "jpeg",
    "png",
    "gif",
    "webp",
    "svg",
    "txt",
    "html",
    "md",
];
const executableLanguages = ["python", "java", "javascript", "php"];
const executableLanguageAliases = {
    py: "python",
    python: "python",
    js: "javascript",
    javascript: "javascript",
    node: "javascript",
    php: "php",
    java: "java",
    cs: "csharp",
    csharp: "csharp",
    "c#": "csharp",
};

// Monaco language mapping
const monacoLanguages = {
    html: "html",
    css: "css",
    javascript: "javascript",
    typescript: "typescript",
    python: "python",
    cpp: "cpp",
    csharp: "csharp",
    java: "java",
    php: "php",
    json: "json",
    xml: "xml",
    sql: "sql",
    yaml: "yaml",
    markdown: "markdown",
    plaintext: "plaintext",
    shell: "shell",
    txt: "plaintext",
    md: "markdown",
    js: "javascript",
    ts: "typescript",
    py: "python",
    cs: "csharp",
};

// File extension to language mapping
const extToLanguage = {
    html: "html",
    css: "css",
    js: "javascript",
    ts: "typescript",
    py: "python",
    cpp: "cpp",
    cs: "csharp",
    java: "java",
    php: "php",
    json: "json",
    xml: "xml",
    sql: "sql",
    yaml: "yaml",
    yml: "yaml",
    md: "markdown",
    txt: "plaintext",
    sh: "shell",
};

function normalizeFileBaseName(fileName, extension) {
    const cleaned = (fileName || "")
        .trim()
        .replace(/[\\/:*?"<>|]/g, "-")
        .replace(/\s+/g, " ");

    const suffix = `.${extension}`.toLowerCase();
    if (cleaned.toLowerCase().endsWith(suffix)) {
        return cleaned.slice(0, -suffix.length).trim();
    }

    return cleaned;
}

function normalizeExecutableLanguage(language) {
    const normalized = (language || "").toLowerCase().trim();
    return executableLanguageAliases[normalized] || normalized;
}

function canExecuteLanguage(language) {
    return executableLanguages.includes(normalizeExecutableLanguage(language));
}

async function executeCodeRequest(language, code) {
    const response = await fetch(window.routes.fileManagerExecute, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": window.csrfToken,
            Accept: "application/json",
        },
        body: JSON.stringify({
            language: normalizeExecutableLanguage(language),
            code,
        }),
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Code execution failed.");
    }

    return data.result || {};
}

// ========== MONACO EDITOR INITIALIZATION ==========
function initMonaco(callback) {
    if (monacoLoaded && typeof monaco !== "undefined") {
        if (callback) callback();
        return;
    }

    // Check if require is available
    if (
        typeof require === "undefined" ||
        typeof require.config === "undefined"
    ) {
        console.error("Monaco loader not loaded. Retrying...");
        setTimeout(() => initMonaco(callback), 500);
        return;
    }

    require.config({
        paths: {
            vs: "https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs",
        },
    });

    // Set Monaco environment
    window.MonacoEnvironment = {
        getWorkerUrl: function (workerId, label) {
            return `data:text/javascript;charset=utf-8,${encodeURIComponent(
                `self.MonacoEnvironment = { baseUrl: 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/' };
                importScripts('https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs/base/worker/workerMain.js');`,
            )}`;
        },
    };

    require(["vs/editor/editor.main"], function () {
        monacoLoaded = true;

        // Define custom dark theme with green text
        monaco.editor.defineTheme("custom-dark", {
            base: "vs-dark",
            inherit: true,
            rules: [
                { token: "", foreground: "4EC9B0", fontStyle: "bold" },
                { token: "comment", foreground: "6A9955" },
                { token: "keyword", foreground: "569CD6", fontStyle: "bold" },
                { token: "string", foreground: "CE9178" },
                { token: "number", foreground: "B5CEA8" },
                { token: "identifier", foreground: "9CDCFE" },
                { token: "type", foreground: "4EC9B0" },
                { token: "function", foreground: "DCDCAA" },
            ],
            colors: {
                "editor.background": "#1e1e1e",
                "editor.foreground": "#4EC9B0",
                "editorCursor.foreground": "#00ff00",
                "editor.lineHighlightBackground": "#2a2a2a",
                "editorLineNumber.foreground": "#858585",
                "editor.selectionBackground": "#264f78",
                "editor.inactiveSelectionBackground": "#3a3d41",
            },
        });

        // Define custom light theme with clear BLACK text
        monaco.editor.defineTheme("custom-light", {
            base: "vs",
            inherit: false,
            rules: [
                { token: "", foreground: "000000" },
                { token: "comment", foreground: "008000", fontStyle: "italic" },
                { token: "keyword", foreground: "0000FF", fontStyle: "bold" },
                { token: "string", foreground: "A31515" },
                { token: "string.escape", foreground: "A31515" },
                { token: "number", foreground: "098658" },
                { token: "number.float", foreground: "098658" },
                { token: "identifier", foreground: "000000" },
                { token: "type", foreground: "267f99" },
                { token: "type.identifier", foreground: "267f99" },
                { token: "function", foreground: "000000" },
                { token: "variable", foreground: "000000" },
                { token: "variable.predefined", foreground: "000000" },
                { token: "constant", foreground: "000000" },
                { token: "tag", foreground: "800000" },
                { token: "attribute.name", foreground: "FF0000" },
                { token: "attribute.value", foreground: "0000FF" },
                { token: "delimiter", foreground: "000000" },
                { token: "delimiter.bracket", foreground: "000000" },
                { token: "operator", foreground: "000000" },
                { token: "predefined", foreground: "000000" },
                { token: "text", foreground: "000000" },
                { token: "metatag", foreground: "000000" },
                { token: "metatag.content", foreground: "000000" },
            ],
            colors: {
                "editor.background": "#ffffff",
                "editor.foreground": "#000000",
                "editorCursor.foreground": "#000000",
                "editor.lineHighlightBackground": "#f8f8f8",
                "editorLineNumber.foreground": "#237893",
                "editorLineNumber.activeForeground": "#0b216f",
                "editor.selectionBackground": "#add6ff",
                "editor.inactiveSelectionBackground": "#e5ebf1",
                "editorIndentGuide.background": "#d3d3d3",
                "editorIndentGuide.activeBackground": "#939393",
            },
        });

        if (callback) callback();
    });
}

function createMonacoEditor(containerId, options = {}) {
    const container = document.getElementById(containerId);

    if (!container) {
        return null;
    }

    // Make sure container is interactive
    container.style.pointerEvents = "auto";
    container.style.userSelect = "text";

    const defaultOptions = {
        value: options.value || "",
        language: options.language || "plaintext",
        theme: options.theme || "custom-dark",
        fontSize: options.fontSize || 18,
        fontFamily: "'Consolas', 'Monaco', 'Courier New', monospace",
        fontWeight: "500",
        letterSpacing: 0.5,
        lineHeight: 24,
        automaticLayout: true,
        readOnly: false,
        minimap: { enabled: true },
        scrollBeyondLastLine: false,
        wordWrap: "on",
        lineNumbers: "on",
        renderWhitespace: "selection",
        tabSize: 4,
        insertSpaces: true,
        autoIndent: "full",
        formatOnPaste: true,
        formatOnType: true,
        suggestOnTriggerCharacters: true,
        quickSuggestions: true,
        acceptSuggestionOnEnter: "on",
        snippetSuggestions: "inline",
        folding: true,
        bracketPairColorization: { enabled: true },
        contextmenu: true,
        mouseWheelZoom: true,
        // Force LTR (left-to-right) for code
        domReadOnly: false,
        unicodeHighlight: {
            ambiguousCharacters: false,
        },
    };

    try {
        const editor = monaco.editor.create(container, {
            ...defaultOptions,
            ...options,
        });

        // Ensure editor is interactive
        editor.updateOptions({ readOnly: false });

        // Force LTR direction
        const editorDomNode = editor.getDomNode();
        if (editorDomNode) {
            editorDomNode.style.direction = "ltr";
            editorDomNode.style.textAlign = "left";

            // Find and force LTR on all text areas
            const textAreas = editorDomNode.querySelectorAll(
                "textarea, .view-lines, .view-line",
            );
            textAreas.forEach((el) => {
                el.style.direction = "ltr";
                el.style.textAlign = "left";
            });
        }

        return editor;
    } catch (e) {
        console.error("Error creating Monaco editor:", e);
        return null;
    }
}

// ========== MODAL FUNCTIONS ==========

function closeDashboardSidebarIfMobile() {
    if (window.innerWidth >= 1024) return;

    const maybeClose = window.closeDashboardSidebar;
    if (typeof maybeClose === "function") {
        maybeClose();
    }
}

function layoutEditorSoon(editor) {
    if (!editor) return;

    requestAnimationFrame(() => {
        editor.layout();
    });
}

function resetCreateFullscreenState() {
    const modal = document.getElementById("create-file-modal");
    const fullscreenIcon = document.getElementById("fullscreen-icon");

    isFullscreen = false;
    if (modal) modal.classList.remove("is-fullscreen");
    if (fullscreenIcon) {
        fullscreenIcon.classList.remove("fa-compress");
        fullscreenIcon.classList.add("fa-expand");
    }
}

function resetEditFullscreenState() {
    const modal = document.getElementById("edit-modal");
    const fullscreenIcon = document.getElementById("edit-fullscreen-icon");

    isEditFullscreen = false;
    if (modal) modal.classList.remove("is-fullscreen");
    if (fullscreenIcon) {
        fullscreenIcon.classList.remove("fa-compress");
        fullscreenIcon.classList.add("fa-expand");
    }
}

// Folder Modal
function openCreateFolderModal() {
    document.getElementById("create-folder-modal").classList.remove("hidden");
}

function closeCreateFolderModal() {
    document.getElementById("create-folder-modal").classList.add("hidden");
    document.getElementById("create-folder-form").reset();
}

// Create File Modal with Monaco
function openCreateFileModal() {
    closeDashboardSidebarIfMobile();

    const modal = document.getElementById("create-file-modal");
    resetCreateFullscreenState();
    modal.classList.remove("hidden");
    document.body.classList.add("file-editor-open");

    // Update folder_id from URL
    const urlParams = new URLSearchParams(window.location.search);
    const folderId = urlParams.get("folder");
    const folderIdInput = document.getElementById("create-file-folder-id");
    if (folderIdInput) {
        folderIdInput.value = folderId || "";
    }

    let monacoAttempts = 0;
    const maxAttempts = 3;

    function tryInitMonaco() {
        monacoAttempts++;

        setTimeout(function () {
            initMonaco(function () {
                const container = document.getElementById("monaco-create-editor");
                if (!container) return;

                if (createEditor) {
                    createEditor.dispose();
                    createEditor = null;
                }

                container.innerHTML = "";
                container.style.width = "100%";
                container.style.height = "100%";
                container.style.minHeight = "0";
                container.style.display = "block";

                const langSelect = document.getElementById("language-select");
                const initialLang = langSelect ? langSelect.value : "plaintext";

                try {
                    createEditor = createMonacoEditor("monaco-create-editor", {
                        language: monacoLanguages[initialLang] || "plaintext",
                        theme: "vs-dark",
                        value: "",
                    });

                    if (createEditor) {
                        createEditor.addCommand(
                            monaco.KeyMod.CtrlCmd | monaco.KeyCode.KeyS,
                            function () {
                                const submitBtn = document.querySelector('button[form="create-file-form"]');
                                if (submitBtn) submitBtn.click();
                            },
                        );

                        setTimeout(() => {
                            createEditor.layout();
                            createEditor.focus();
                            setDefaultContent("plaintext");
                            if (langSelect) langSelect.value = "plaintext";
                            // Hide fallback textarea if Monaco loaded successfully
                            const fallback = document.getElementById("create-file-fallback-textarea");
                            if (fallback) fallback.style.display = "none";
                        }, 100);
                    }
                } catch (e) {
                    console.error("Monaco failed:", e);
                    showFallbackTextarea();
                }
            });

            // If Monaco still not loaded after timeout, show fallback
            setTimeout(() => {
                if (!createEditor && monacoAttempts < maxAttempts) {
                    tryInitMonaco();
                } else if (!createEditor) {
                    showFallbackTextarea();
                }
            }, 3000);

        }, monacoAttempts === 1 ? 150 : 1000);
    }

    function showFallbackTextarea() {
        const container = document.getElementById("monaco-create-editor");
        if (container) container.style.display = "none";

        let fallback = document.getElementById("create-file-fallback-textarea");
        if (!fallback) {
            fallback = document.createElement("textarea");
            fallback.id = "create-file-fallback-textarea";
            fallback.className = "file-editor-fallback";
            fallback.placeholder = "اكتب محتوى الملف هنا...";

            // البحث عن المكان المناسب لإدراج textarea
            const editorWrapper = container ? container.parentElement : null;
            if (editorWrapper) {
                // ابحث عن آخر عنصر في الـ wrapper
                const lastChild = editorWrapper.lastElementChild;
                if (lastChild) {
                    lastChild.after(fallback);
                } else {
                    editorWrapper.appendChild(fallback);
                }
            } else {
                // إذا لم نجد wrapper، أضفه مباشرة بعد container
                if (container && container.parentNode) {
                    container.parentNode.insertBefore(fallback, container.nextSibling);
                }
            }
        }

        fallback.className = "file-editor-fallback";
        fallback.style.display = "block";
        fallback.focus();
    }

    tryInitMonaco();
}

function closeCreateFileModal() {
    const modal = document.getElementById("create-file-modal");
    const form = document.getElementById("create-file-form");
    const container = document.getElementById("monaco-create-editor");
    const fallback = document.getElementById("create-file-fallback-textarea");

    if (modal) modal.classList.add("hidden");
    if (form) form.reset();
    if (container) container.style.display = "block";
    if (fallback) fallback.style.display = "none";
    document.body.classList.remove("file-editor-open");

    // Reset Monaco editor
    if (createEditor) {
        createEditor.setValue("");
    }

    // Reset UI
    const previewPanel = document.getElementById("html-preview-panel");
    const outputContainer = document.getElementById("output-console-container");
    const runBtn = document.getElementById("run-code-btn");
    const previewBtn = document.getElementById("preview-html-btn");

    if (previewPanel) previewPanel.classList.add("hidden");
    if (outputContainer) outputContainer.classList.add("hidden");
    if (runBtn) runBtn.classList.add("hidden");
    if (previewBtn) previewBtn.classList.add("hidden");

    resetCreateFullscreenState();
}

// Upload Modal
function openUploadModal() {
    document.getElementById("upload-modal").classList.remove("hidden");

    // Update folder_id from URL
    const urlParams = new URLSearchParams(window.location.search);
    const folderId = urlParams.get("folder");
    const folderIdInput = document.getElementById("upload-folder-id");
    if (folderIdInput) {
        folderIdInput.value = folderId || "";
        console.log("Upload modal opened - folder_id set to:", folderId);
    }
}

function closeUploadModal() {
    document.getElementById("upload-modal").classList.add("hidden");
    document.getElementById("upload-form").reset();
    const fileNameEl = document.getElementById("file-name");
    if (fileNameEl && window.translations && window.translations.drag_drop) {
        fileNameEl.textContent = window.translations.drag_drop;
    }
}

// Edit Modal with Monaco
function openEditModal() {
    closeDashboardSidebarIfMobile();

    const modal = document.getElementById("edit-modal");
    resetEditFullscreenState();
    modal.classList.remove("hidden");
    document.body.classList.add("file-editor-open");

    let monacoAttempts = 0;
    const maxAttempts = 3;

    function tryInitMonaco() {
        monacoAttempts++;

        setTimeout(function () {
            initMonaco(function () {
                const container = document.getElementById("monaco-edit-editor");

                // Dispose old editor if exists
                if (editEditor) {
                    editEditor.dispose();
                    editEditor = null;
                }

                // Clear container
                if (container) {
                    container.innerHTML = "";
                }

                container.style.width = "100%";
                container.style.height = "100%";
                container.style.minHeight = "0";
                container.style.display = "block";

                // Create new editor
                try {
                    editEditor = createMonacoEditor("monaco-edit-editor", {
                        language: "plaintext",
                        theme: "vs-dark",
                        value: "",
                    });

                    if (editEditor) {
                        // Ctrl+S to save
                        editEditor.addCommand(
                            monaco.KeyMod.CtrlCmd | monaco.KeyCode.KeyS,
                            function () {
                                saveEditedDocument();
                            },
                        );

                        // Add click listener to ensure focus
                        if (container) {
                            container.addEventListener("click", function () {
                                if (editEditor) editEditor.focus();
                            });
                        }

                        // Force layout and focus
                        setTimeout(() => {
                            editEditor.layout();
                            editEditor.focus();
                            // Hide fallback textarea if Monaco loaded successfully
                            const fallback = document.getElementById("edit-file-fallback-textarea");
                            if (fallback) fallback.style.display = "none";
                        }, 100);
                    }
                } catch (e) {
                    console.error("Monaco failed:", e);
                    showEditFallbackTextarea();
                }
            });

            // If Monaco still not loaded after timeout, show fallback
            setTimeout(() => {
                if (!editEditor && monacoAttempts < maxAttempts) {
                    tryInitMonaco();
                } else if (!editEditor) {
                    showEditFallbackTextarea();
                }
            }, 3000);

        }, monacoAttempts === 1 ? 150 : 1000);
    }

    function showEditFallbackTextarea() {
        const container = document.getElementById("monaco-edit-editor");
        if (container) container.style.display = "none";

        let fallback = document.getElementById("edit-file-fallback-textarea");
        if (!fallback) {
            fallback = document.createElement("textarea");
            fallback.id = "edit-file-fallback-textarea";
            fallback.className = "file-editor-fallback";
            fallback.placeholder = "محتوى الملف...";

            // البحث عن المكان المناسب لإدراج textarea
            const editorWrapper = container ? container.parentElement : null;
            if (editorWrapper) {
                const lastChild = editorWrapper.lastElementChild;
                if (lastChild) {
                    lastChild.after(fallback);
                } else {
                    editorWrapper.appendChild(fallback);
                }
            } else {
                if (container && container.parentNode) {
                    container.parentNode.insertBefore(fallback, container.nextSibling);
                }
            }
        }

        fallback.className = "file-editor-fallback";
        fallback.style.display = "block";
        fallback.focus();
    }

    tryInitMonaco();
}

function closeEditModal() {
    const modal = document.getElementById("edit-modal");
    const container = document.getElementById("monaco-edit-editor");
    const fallback = document.getElementById("edit-file-fallback-textarea");

    if (modal) modal.classList.add("hidden");
    if (container) container.style.display = "block";
    if (fallback) fallback.style.display = "none";
    document.body.classList.remove("file-editor-open");

    if (editEditor) {
        editEditor.setValue("");
    }

    currentEditDocId = null;
    currentEditFileType = null;
    isPreviewVisible = false;

    // Reset UI
    const previewPanel = document.getElementById("edit-preview-panel");
    const outputContainer = document.getElementById("edit-output-container");

    if (previewPanel) previewPanel.classList.add("hidden");
    if (outputContainer) outputContainer.classList.add("hidden");

    resetEditFullscreenState();
}

// Delete Confirmation Modal
function closeDeleteModal() {
    document.getElementById("delete-modal").classList.add("hidden");
    deleteTarget = { type: null, id: null };
}

// Access Modal
function openAccessModal() {
    if (!selectedItem.id || selectedItem.type !== "folder") return;
    document.getElementById("access-modal").classList.remove("hidden");
    loadFolderAccess(selectedItem.id);
}

function openDocumentAccessModal() {
    if (!selectedItem.id || selectedItem.type !== "document") return;
    document.getElementById("access-modal").classList.remove("hidden");
    loadDocumentAccess(selectedItem.id);
}

function closeAccessModal() {
    document.getElementById("access-modal").classList.add("hidden");
    accessUsers = [];
    const container = document.getElementById("selected-users");
    if (container) container.innerHTML = "";
    const searchInput = document.getElementById("user-search");
    if (searchInput) searchInput.value = "";
    const resultsContainer = document.getElementById("user-search-results");
    if (resultsContainer) resultsContainer.classList.add("hidden");
}

// ========== MONACO EDITOR FUNCTIONS ==========

function changeEditorLanguage(language) {
    if (!createEditor || !monacoLoaded) return;

    const monacoLang = monacoLanguages[language] || "plaintext";
    const currentContent = createEditor.getValue().trim();

    monaco.editor.setModelLanguage(createEditor.getModel(), monacoLang);

    // Show/hide run button for executable languages
    const runBtn = document.getElementById("run-code-btn");
    const previewBtn = document.getElementById("preview-html-btn");
    const outputContainer = document.getElementById("output-console-container");

    if (canExecuteLanguage(language)) {
        if (runBtn) runBtn.classList.remove("hidden");
        if (outputContainer) outputContainer.classList.remove("hidden");
    } else {
        if (runBtn) runBtn.classList.add("hidden");
        if (outputContainer) outputContainer.classList.add("hidden");
    }

    // Show preview for HTML
    if (language === "html") {
        if (previewBtn) previewBtn.classList.remove("hidden");
    } else {
        if (previewBtn) previewBtn.classList.add("hidden");
        const previewPanel = document.getElementById("html-preview-panel");
        if (previewPanel) previewPanel.classList.add("hidden");
    }

    // Set default content when:
    // 1. Editor is empty
    // 2. Content matches another template (user just changed language)
    const templates = getTemplates();
    const contentIsTemplate = Object.values(templates).some(
        (t) => t.trim() === currentContent,
    );

    if (currentContent === "" || contentIsTemplate) {
        setDefaultContent(language);
    }
}

function getTemplates() {
    return {
        html: `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Hello World!</h1>
    <p>Welcome to my page.</p>

    <script>
        console.log('Page loaded!');
    </script>
</body>
</html>`,
        css: `/* CSS Stylesheet */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    background-color: #f4f4f4;
    color: #333;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

h1, h2, h3 {
    margin-bottom: 1rem;
}

.button {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.button:hover {
    background-color: #0056b3;
}`,
        python: `# Python Program
def main():
    """Main function"""
    print("Hello, World!")

    # Example: Working with lists
    numbers = [1, 2, 3, 4, 5]
    squared = [x**2 for x in numbers]
    print(f"Squared numbers: {squared}")

if __name__ == "__main__":
    main()`,
        javascript: `// JavaScript Program
function main() {
    console.log("Hello, World!");

    // Example: Working with arrays
    const numbers = [1, 2, 3, 4, 5];
    const doubled = numbers.map(n => n * 2);
    console.log("Doubled:", doubled);

    // Example: Async function
    async function fetchData() {
        try {
            const response = await fetch('https://api.example.com/data');
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error:', error);
        }
    }
}

main();`,
        typescript: `// TypeScript Program
interface User {
    id: number;
    name: string;
    email: string;
}

function greet(user: User): string {
    return \`Hello, \${user.name}!\`;
}

const user: User = {
    id: 1,
    name: "John Doe",
    email: "john@example.com"
};

console.log(greet(user));`,
        cpp: `#include <iostream>
#include <string>
#include <vector>

using namespace std;

int main() {
    cout << "Hello, World!" << endl;

    // Example: Working with vectors
    vector<int> numbers = {1, 2, 3, 4, 5};

    cout << "Numbers: ";
    for (int num : numbers) {
        cout << num << " ";
    }
    cout << endl;

    return 0;
}`,
        csharp: `using System;
using System.Collections.Generic;

class Program {
    static void Main(string[] args) {
        Console.WriteLine("Hello, World!");

        // Example: Working with lists
        List<int> numbers = new List<int> { 1, 2, 3, 4, 5 };

        Console.Write("Numbers: ");
        foreach (int num in numbers) {
            Console.Write(num + " ");
        }
        Console.WriteLine();
    }
}`,
        java: `import java.util.ArrayList;
import java.util.List;

public class Main {
    public static void main(String[] args) {
        System.out.println("Hello, World!");

        // Example: Working with lists
        List<Integer> numbers = new ArrayList<>();
        numbers.add(1);
        numbers.add(2);
        numbers.add(3);

        System.out.print("Numbers: ");
        for (int num : numbers) {
            System.out.print(num + " ");
        }
        System.out.println();
    }
}`,
        php: `<?php
/**
 * PHP Program
 */

echo "Hello, World!\\n";

// Example: Working with arrays
$numbers = [1, 2, 3, 4, 5];
$doubled = array_map(fn($n) => $n * 2, $numbers);

echo "Doubled: " . implode(", ", $doubled) . "\\n";

// Example: Simple function
function greet(string $name): string {
    return "Hello, {$name}!";
}

echo greet("User") . "\\n";
?>`,
        json: `{
    "name": "My Project",
    "version": "1.0.0",
    "description": "A sample JSON file",
    "author": {
        "name": "Your Name",
        "email": "your@email.com"
    },
    "settings": {
        "theme": "dark",
        "language": "en",
        "notifications": true
    },
    "data": [
        { "id": 1, "value": "Item 1" },
        { "id": 2, "value": "Item 2" },
        { "id": 3, "value": "Item 3" }
    ]
}`,
        xml: `<?xml version="1.0" encoding="UTF-8"?>
<root>
    <project>
        <name>My Project</name>
        <version>1.0.0</version>
        <description>A sample XML file</description>
    </project>
    <settings>
        <theme>dark</theme>
        <language>en</language>
    </settings>
    <items>
        <item id="1">Item 1</item>
        <item id="2">Item 2</item>
        <item id="3">Item 3</item>
    </items>
</root>`,
        sql: `-- SQL Script
-- Create a sample table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO users (name, email) VALUES
    ('John Doe', 'john@example.com'),
    ('Jane Smith', 'jane@example.com'),
    ('Bob Wilson', 'bob@example.com');

-- Select all users
SELECT * FROM users;

-- Select with conditions
SELECT name, email
FROM users
WHERE created_at > '2024-01-01'
ORDER BY name ASC;`,
        yaml: `# YAML Configuration File
name: My Project
version: 1.0.0
description: A sample YAML file

author:
  name: Your Name
  email: your@email.com

settings:
  theme: dark
  language: en
  notifications: true

database:
  host: localhost
  port: 3306
  name: myapp

features:
  - authentication
  - notifications
  - analytics`,
        shell: `#!/bin/bash
# Shell Script

echo "Hello, World!"

# Variables
NAME="User"
echo "Welcome, $NAME!"

# Example: Loop
for i in {1..5}; do
    echo "Number: $i"
done

# Example: Function
greet() {
    echo "Hello, $1!"
}

greet "Developer"`,
        markdown: `# My Document

## Introduction

This is a sample **Markdown** document with *formatted* text.

## Features

- Easy to read
- Easy to write
- Supports formatting

## Code Example

\`\`\`javascript
console.log("Hello, World!");
\`\`\`

## Links

[Visit Example](https://example.com)

## Table

| Name | Description |
|------|-------------|
| Item 1 | First item |
| Item 2 | Second item |
`,
        plaintext: `Welcome to the Text Editor!

This is a plain text file. You can write any content here.

Tips:
- Press Ctrl+S to save
- Use the language selector to change file type
- Click Run to execute code (for supported languages)
`,
    };
}

function setDefaultContent(language) {
    const templates = getTemplates();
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
    const label = document.getElementById("font-size-label");
    if (label) label.textContent = size + "px";
    if (createEditor) {
        createEditor.updateOptions({ fontSize: parseInt(size) });
    }
    if (editEditor) {
        editEditor.updateOptions({ fontSize: parseInt(size) });
    }
}

function formatCode() {
    if (createEditor) {
        createEditor.getAction("editor.action.formatDocument").run();
    }
}

function copyCode() {
    if (createEditor) {
        navigator.clipboard.writeText(createEditor.getValue());
        showNotification(
            "success",
            window.translations?.code_copied || "Code copied to clipboard!",
        );
    }
}

function changeEditLanguage(language) {
    if (!editEditor || !monacoLoaded) return;

    const monacoLang = monacoLanguages[language] || "plaintext";
    monaco.editor.setModelLanguage(editEditor.getModel(), monacoLang);
    currentEditFileType = language;

    // Show/hide run button
    const runBtn = document.getElementById("edit-run-btn");
    const previewBtn = document.getElementById("toggle-edit-preview-btn");
    const outputContainer = document.getElementById("edit-output-container");

    if (canExecuteLanguage(language)) {
        if (runBtn) runBtn.classList.remove("hidden");
        if (outputContainer) outputContainer.classList.remove("hidden");
    } else {
        if (runBtn) runBtn.classList.add("hidden");
        if (outputContainer) outputContainer.classList.add("hidden");
    }

    // Show preview for HTML/MD
    if (language === "html" || language === "markdown") {
        if (previewBtn) previewBtn.classList.remove("hidden");
    } else {
        if (previewBtn) previewBtn.classList.add("hidden");
        const previewPanel = document.getElementById("edit-preview-panel");
        if (previewPanel) previewPanel.classList.add("hidden");
    }
}

// ========== CODE EXECUTION ==========

async function runCode() {
    const language = document.getElementById("language-select").value;

    // Get code from Monaco editor or fallback textarea
    const fallbackTextarea = document.getElementById("create-file-fallback-textarea");
    const code = createEditor
        ? createEditor.getValue()
        : (fallbackTextarea ? fallbackTextarea.value : "");

    if (!code.trim()) {
        showOutput("No code to run!", "error");
        return;
    }

    if (!canExecuteLanguage(language)) {
        showOutput(
            `Language "${language}" is not supported for execution.`,
            "error",
        );
        return;
    }

    showOutput("Running...", "info");

    try {
        const result = await executeCodeRequest(language, code);
        const output = result.output || "";
        const stderr = result.stderr || "";

        if (stderr) {
            showOutput(stderr, "error");
        } else if (output) {
            showOutput(output, "success");
        } else {
            showOutput("Program executed with no output.", "info");
        }
    } catch (error) {
        showOutput("Error executing code: " + error.message, "error");
    }
}

async function runEditCode() {
    const language = document.getElementById("edit-language-select").value;

    // Get code from Monaco editor or fallback textarea
    const fallbackTextarea = document.getElementById("edit-file-fallback-textarea");
    const code = editEditor
        ? editEditor.getValue()
        : (fallbackTextarea ? fallbackTextarea.value : "");

    if (!code.trim()) {
        showEditOutput("No code to run!", "error");
        return;
    }

    if (!canExecuteLanguage(language)) {
        showEditOutput(
            `Language "${language}" is not supported for execution.`,
            "error",
        );
        return;
    }

    showEditOutput("Running...", "info");

    try {
        const result = await executeCodeRequest(language, code);
        const output = result.output || "";
        const stderr = result.stderr || "";

        if (stderr) {
            showEditOutput(stderr, "error");
        } else if (output) {
            showEditOutput(output, "success");
        } else {
            showEditOutput("Program executed with no output.", "info");
        }
    } catch (error) {
        showEditOutput("Error executing code: " + error.message, "error");
    }
}

function showOutput(message, type = "info") {
    const outputConsole = document.getElementById("output-console");
    if (!outputConsole) return;
    const className =
        type === "error" ? "error" : type === "success" ? "success" : "";
    outputConsole.innerHTML = `<pre class="${className}">${escapeHtml(message)}</pre>`;
}

function showEditOutput(message, type = "info") {
    const outputConsole = document.getElementById("edit-output-console");
    if (!outputConsole) return;
    const className =
        type === "error" ? "error" : type === "success" ? "success" : "";
    outputConsole.innerHTML = `<pre class="${className}">${escapeHtml(message)}</pre>`;
}

function clearOutput() {
    const outputConsole = document.getElementById("output-console");
    if (outputConsole)
        outputConsole.innerHTML =
            '<span class="text-gray-500">// Output will appear here...</span>';
}

function clearEditOutput() {
    const outputConsole = document.getElementById("edit-output-console");
    if (outputConsole)
        outputConsole.innerHTML =
            '<span class="text-gray-500">// Output will appear here...</span>';
}

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

// ========== HTML PREVIEW ==========

function toggleHTMLPreview() {
    const previewPanel = document.getElementById("html-preview-panel");
    const btnText = document.getElementById("preview-btn-text");

    if (!previewPanel) return;

    if (previewPanel.classList.contains("hidden")) {
        previewPanel.classList.remove("hidden");
        if (btnText) btnText.textContent = "Hide Preview";
        refreshHTMLPreview();
    } else {
        previewPanel.classList.add("hidden");
        if (btnText) btnText.textContent = "Show Preview";
    }
}

function refreshHTMLPreview() {
    // Get content from Monaco editor or fallback textarea
    const fallbackTextarea = document.getElementById("create-file-fallback-textarea");
    const content = createEditor
        ? createEditor.getValue()
        : (fallbackTextarea ? fallbackTextarea.value : "");

    const iframe = document.getElementById("html-preview-iframe");
    if (!iframe) return;

    const doc = iframe.contentDocument || iframe.contentWindow.document;
    doc.open();
    doc.write(content);
    doc.close();
}

function toggleEditPreview() {
    const previewPanel = document.getElementById("edit-preview-panel");
    const btnText = document.getElementById("edit-preview-btn-text");

    if (!previewPanel) return;

    isPreviewVisible = !isPreviewVisible;

    if (isPreviewVisible) {
        previewPanel.classList.remove("hidden");
        if (btnText) btnText.textContent = "Hide";
        refreshEditPreview();
    } else {
        previewPanel.classList.add("hidden");
        if (btnText) btnText.textContent = "Preview";
    }
}

function refreshEditPreview() {
    // Get content from Monaco editor or fallback textarea
    const fallbackTextarea = document.getElementById("edit-file-fallback-textarea");
    const content = editEditor
        ? editEditor.getValue()
        : (fallbackTextarea ? fallbackTextarea.value : "");

    if (currentEditFileType === "html") {
        const iframe = document.getElementById("edit-preview-iframe");
        if (iframe) {
            const doc = iframe.contentDocument || iframe.contentWindow.document;
            doc.open();
            doc.write(content);
            doc.close();
        }
    } else if (
        currentEditFileType === "markdown" ||
        currentEditFileType === "md"
    ) {
        const previewContent = document.getElementById("edit-preview-content");
        if (previewContent) {
            previewContent.innerHTML = `<div class="prose prose-sm max-w-none p-4">${convertMarkdownToHTML(content)}</div>`;
        }
    }
}

function convertMarkdownToHTML(markdown) {
    if (!markdown) return "";

    let html = markdown
        // Headers
        .replace(
            /^### (.*$)/gim,
            '<h3 class="text-xl font-bold mt-6 mb-3">$1</h3>',
        )
        .replace(
            /^## (.*$)/gim,
            '<h2 class="text-2xl font-bold mt-8 mb-4">$1</h2>',
        )
        .replace(
            /^# (.*$)/gim,
            '<h1 class="text-3xl font-bold mt-10 mb-5 border-b pb-2">$1</h1>',
        )
        // Bold and Italic
        .replace(/\*\*\*(.*?)\*\*\*/gim, "<strong><em>$1</em></strong>")
        .replace(/\*\*(.*?)\*\*/gim, "<strong>$1</strong>")
        .replace(/\*(.*?)\*/gim, "<em>$1</em>")
        // Links
        .replace(
            /\[(.*?)\]\((.*?)\)/gim,
            '<a href="$2" class="text-blue-600 hover:underline">$1</a>',
        )
        // Images
        .replace(
            /!\[(.*?)\]\((.*?)\)/gim,
            '<img src="$2" alt="$1" class="max-w-full h-auto my-4 rounded">',
        )
        // Code blocks
        .replace(
            /```([\s\S]*?)```/gim,
            '<pre class="bg-gray-800 text-gray-100 p-4 rounded-lg overflow-x-auto my-4"><code>$1</code></pre>',
        )
        // Inline code
        .replace(
            /`([^`]+)`/gim,
            '<code class="bg-gray-200 text-red-600 px-2 py-1 rounded text-sm font-mono">$1</code>',
        )
        // Lists
        .replace(/^\* (.*$)/gim, '<li class="ml-6 mb-1">$1</li>')
        .replace(/^- (.*$)/gim, '<li class="ml-6 mb-1">$1</li>')
        .replace(/^\d+\. (.*$)/gim, '<li class="ml-6 mb-1">$1</li>')
        // Blockquotes
        .replace(
            /^> (.*$)/gim,
            '<blockquote class="border-l-4 border-gray-300 pl-4 italic my-4">$1</blockquote>',
        )
        // Horizontal rule
        .replace(/^---$/gim, '<hr class="my-8 border-gray-300">')
        // Line breaks
        .replace(/\n\n/g, '</p><p class="mb-4">')
        .replace(/\n/g, "<br>");

    // Wrap in paragraph if not already wrapped
    if (!html.startsWith("<")) {
        html = '<p class="mb-4">' + html + "</p>";
    }

    // Wrap lists
    html = html.replace(
        /(<li.*?<\/li>)+/g,
        '<ul class="list-disc my-4">$&</ul>',
    );

    return html;
}

// ========== FULLSCREEN FUNCTIONS ==========

function toggleFullscreenModal() {
    const modal = document.getElementById("create-file-modal");
    const fullscreenIcon = document.getElementById("fullscreen-icon");

    if (!modal || !fullscreenIcon) return;

    isFullscreen = !isFullscreen;
    modal.classList.toggle("is-fullscreen", isFullscreen);
    fullscreenIcon.classList.toggle("fa-expand", !isFullscreen);
    fullscreenIcon.classList.toggle("fa-compress", isFullscreen);

    const editorContainer = document.getElementById("monaco-create-editor");
    if (editorContainer) {
        editorContainer.style.height = "100%";
    }

    if (createEditor) {
        setTimeout(() => {
            layoutEditorSoon(createEditor);
            createEditor.focus();
        }, 100);
    }
}

function toggleEditFullscreen() {
    const modal = document.getElementById("edit-modal");
    const fullscreenIcon = document.getElementById("edit-fullscreen-icon");

    if (!modal || !fullscreenIcon) return;

    isEditFullscreen = !isEditFullscreen;
    modal.classList.toggle("is-fullscreen", isEditFullscreen);
    fullscreenIcon.classList.toggle("fa-expand", !isEditFullscreen);
    fullscreenIcon.classList.toggle("fa-compress", isEditFullscreen);

    const editEditorContainer = document.getElementById("monaco-edit-editor");
    if (editEditorContainer) {
        editEditorContainer.style.height = "100%";
    }

    if (editEditor) {
        setTimeout(() => {
            layoutEditorSoon(editEditor);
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
    // Remove selected class from all cards
    document.querySelectorAll(".folder-card").forEach((card) => {
        card.classList.remove("selected");
        card.querySelector("div").classList.remove(
            "border-[#00838f]",
            "bg-[#00838f]/5",
        );
    });

    // Add selected class to clicked card
    const card = document.querySelector(
        `.folder-card[data-type="${type}"][data-id="${id}"]`,
    );
    if (card) {
        card.classList.add("selected");
        card.querySelector("div").classList.add(
            "border-[#00838f]",
            "bg-[#00838f]/5",
        );
    }

    selectedItem = { type, id };
    loadItemDetails(type, id);
}

async function loadItemDetails(type, id) {
    const requestId = ++loadItemDetailsRequestId;
    const sidebarDefault = document.getElementById("sidebar-default");
    const sidebarFolder = document.getElementById("sidebar-folder");
    const sidebarDocument = document.getElementById("sidebar-document");
    const detailsPanel = document.getElementById("file-details-panel");

    if (detailsPanel && window.innerWidth < 1024) {
        detailsPanel.classList.remove("hidden");
        detailsPanel.classList.add("block");
    }

    // Hide all sidebars first
    if (sidebarDefault) sidebarDefault.classList.add("hidden");
    if (sidebarFolder) sidebarFolder.classList.add("hidden");
    if (sidebarDocument) sidebarDocument.classList.add("hidden");

    if (type === "folder") {
        try {
            const [detailsRes, accessRes] = await Promise.all([
                fetch(`/dashboard/folders/${id}/details`),
                fetch(`/dashboard/folders/${id}/access`),
            ]);

            const data = await detailsRes.json();
            const accessData = await accessRes.json();

            if (requestId !== loadItemDetailsRequestId || selectedItem.type !== type || selectedItem.id !== id) {
                return;
            }

            if (data.success) {
                const f = data.folder;
                const nameEl = document.getElementById("folder-name-preview");
                const descEl = document.getElementById("folder-description");
                const filesEl = document.getElementById("folder-total-files");
                const sizeEl = document.getElementById("folder-size");
                const fileTypesEl =
                    document.getElementById("folder-file-types");
                const iconEl = document.getElementById("folder-icon-preview");

                if (nameEl) nameEl.textContent = f.name;
                if (descEl)
                    descEl.textContent = f.description || "No description";
                if (filesEl) filesEl.textContent = f.total_files;
                if (sizeEl) sizeEl.textContent = f.formatted_size;
                if (fileTypesEl) fileTypesEl.textContent = f.file_types || "-";
                if (iconEl)
                    iconEl.innerHTML = `<i class="fa-solid fa-folder" style="color: ${f.color || "#00838f"}"></i>`;

                // Show manage access button for folders
                const folderManageAccessBtn = document.getElementById(
                    "folder-manage-access-btn",
                );
                if (folderManageAccessBtn) {
                    folderManageAccessBtn.style.display = "block";
                }

                // Show shared users
                if (
                    accessData.success &&
                    accessData.access &&
                    accessData.access.length > 0
                ) {
                    const sharedSection = document.getElementById(
                        "folder-shared-with-section",
                    );
                    const sharedUsersContainer = document.getElementById(
                        "folder-shared-users",
                    );

                    if (sharedSection && sharedUsersContainer) {
                        sharedSection.style.display = "block";
                        sharedUsersContainer.innerHTML = accessData.access
                            .map(
                                (user) => `
                            <div class="flex items-center gap-2 bg-gray-50 rounded-lg px-3 py-2">
                                <img src="${user.avatar || "/images/default-avatar.png"}"
                                     alt="${user.name}"
                                     class="w-6 h-6 rounded-full border border-gray-200">
                                <span class="text-xs text-gray-700">${user.name}</span>
                            </div>
                        `,
                            )
                            .join("");
                    }
                } else {
                    const sharedSection = document.getElementById(
                        "folder-shared-with-section",
                    );
                    if (sharedSection) sharedSection.style.display = "none";
                }

                if (sidebarFolder) sidebarFolder.classList.remove("hidden");
            }
        } catch (error) {
            console.error("Error loading folder details:", error);
            if (sidebarDefault) sidebarDefault.classList.remove("hidden");
        }
    } else if (type === "document") {
        try {
            const [detailsRes, accessRes] = await Promise.all([
                fetch(`/dashboard/file-manager/${id}/details`),
                fetch(`/dashboard/file-manager/${id}/access`),
            ]);

            const data = await detailsRes.json();
            const accessData = await accessRes.json();

            if (requestId !== loadItemDetailsRequestId || selectedItem.type !== type || selectedItem.id !== id) {
                return;
            }

            if (data.success) {
                const d = data.document;
                const nameEl = document.getElementById("document-name-preview");
                const byEl = document.getElementById("document-uploaded-by");
                const atEl = document.getElementById("document-uploaded-at");
                const sizeEl = document.getElementById("document-size");
                const typeEl = document.getElementById("document-type");
                const descEl = document.getElementById("document-description");
                const editBtn = document.getElementById("edit-btn");
                const downloadLink = document.getElementById(
                    "document-preview-link",
                );
                const iconEl = document.getElementById("document-icon-preview");

                if (nameEl) nameEl.textContent = d.file_name;
                if (byEl) byEl.textContent = d.uploaded_by;
                if (atEl) atEl.textContent = d.created_at;
                if (sizeEl) sizeEl.textContent = d.file_size;
                if (typeEl) typeEl.textContent = d.file_type.toUpperCase();
                if (descEl) descEl.textContent = d.description || "-";

                // Update document icon
                if (iconEl && d.file_icon) {
                    iconEl.innerHTML = `<i class="fa-solid ${d.file_icon} text-4xl ${d.file_icon_color || "text-gray-500"}"></i>`;
                }

                // Update download link
                if (downloadLink) {
                    downloadLink.href = `/dashboard/file-manager/${id}/download`;
                }

                // Show/hide buttons based on file type
                if (editBtn) {
                    if (editableTypes.includes(d.file_type.toLowerCase())) {
                        editBtn.classList.remove("hidden");
                    } else {
                        editBtn.classList.add("hidden");
                    }
                }

                // Show manage access button for documents
                const manageAccessBtn = document.getElementById(
                    "document-manage-access-btn",
                );
                if (manageAccessBtn) {
                    manageAccessBtn.style.display = "block";
                }

                // Show shared users
                if (
                    accessData.success &&
                    accessData.users &&
                    accessData.users.length > 0
                ) {
                    const sharedSection = document.getElementById(
                        "document-shared-with-section",
                    );
                    const sharedUsersContainer = document.getElementById(
                        "document-shared-users",
                    );

                    if (sharedSection && sharedUsersContainer) {
                        sharedSection.style.display = "block";
                        sharedUsersContainer.innerHTML = accessData.users
                            .map(
                                (user) => `
                            <div class="flex items-center gap-2 bg-gray-50 rounded-lg px-3 py-2">
                                <img src="${user.avatar || "/images/default-avatar.png"}"
                                     alt="${user.name}"
                                     class="w-6 h-6 rounded-full border border-gray-200">
                                <span class="text-xs text-gray-700">${user.name}</span>
                            </div>
                        `,
                            )
                            .join("");
                    }
                } else {
                    const sharedSection = document.getElementById(
                        "document-shared-with-section",
                    );
                    if (sharedSection) sharedSection.style.display = "none";
                }

                if (sidebarDocument) sidebarDocument.classList.remove("hidden");
            }
        } catch (error) {
            console.error("Error loading document details:", error);
            if (sidebarDefault) sidebarDefault.classList.remove("hidden");
        }
    }
}

// ========== DOCUMENT OPERATIONS ==========

async function openDocument(id) {
    try {
        const response = await fetch(`/dashboard/file-manager/${id}/details`);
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
        console.error("Error opening document:", error);
    }
}

// Helper functions for sidebar buttons
function editSelectedDocument() {
    if (selectedItem.type === "document" && selectedItem.id) {
        editDocument(selectedItem.id);
    }
}

function previewSelectedDocument() {
    if (selectedItem.type === "document" && selectedItem.id) {
        previewDocument(selectedItem.id);
    }
}

function deleteSelectedDocument() {
    if (selectedItem.type === "document" && selectedItem.id) {
        showDeleteModal("document", selectedItem.id);
    }
}

function deleteSelectedFolder() {
    if (selectedItem.type === "folder" && selectedItem.id) {
        showDeleteModal("folder", selectedItem.id);
    }
}

function downloadSelectedFolder() {
    if (selectedItem.type === "folder" && selectedItem.id) {
        window.location.href = `/dashboard/folders/${selectedItem.id}/download`;
    }
}

async function editDocument(id) {
    currentEditDocId = id;

    try {
        const [detailsRes, contentRes] = await Promise.all([
            fetch(`/dashboard/file-manager/${id}/details`),
            fetch(`/dashboard/file-manager/${id}/content`),
        ]);

        const details = await detailsRes.json();
        const contentData = await contentRes.json();

        if (details.success && contentData.success) {
            const doc = details.document;
            currentEditFileType =
                extToLanguage[doc.file_type.toLowerCase()] || "plaintext";

            const fileNameEl = document.getElementById("edit-file-name");
            if (fileNameEl) fileNameEl.textContent = doc.file_name;

            // Set language selector
            const langSelect = document.getElementById("edit-language-select");
            if (langSelect) {
                langSelect.value = currentEditFileType;
            }

            openEditModal();

            // Wait for Monaco to initialize then set content
            setTimeout(() => {
                if (editEditor) {
                    editEditor.setValue(contentData.content || "");
                    changeEditLanguage(currentEditFileType);
                }
            }, 200);
        }
    } catch (error) {
        console.error("Error loading document for edit:", error);
    }
}

// ========== PREVIEW MODAL ==========

let previewEditor = null;
let currentPreviewTab = "rendered";
let isPreviewFullscreen = false;
let currentPreviewDocument = null;

async function previewDocument(id) {
    try {
        const response = await fetch(`/dashboard/file-manager/${id}/details`);
        const data = await response.json();

        if (data.success) {
            const doc = data.document;
            currentPreviewDocument = doc;

            // Set title and info
            const titleEl = document.getElementById("preview-title");
            if (titleEl) titleEl.textContent = doc.file_name;

            const typeEl = document.getElementById("preview-file-type");
            if (typeEl) typeEl.textContent = doc.file_type.toUpperCase();

            const sizeEl = document.getElementById("preview-file-size");
            if (sizeEl) sizeEl.textContent = `Size: ${doc.file_size}`;

            const dateEl = document.getElementById("preview-file-date");
            if (dateEl) dateEl.textContent = `Modified: ${doc.created_at}`;

            const downloadBtn = document.getElementById("preview-download-btn");
            if (downloadBtn)
                downloadBtn.href = `/dashboard/file-manager/${id}/download`;

            const fileType = doc.file_type.toLowerCase();

            // Load content based on file type
            if (
                ["jpg", "jpeg", "png", "gif", "webp", "svg"].includes(fileType)
            ) {
                await loadImagePreview(id, doc);
            } else if (fileType === "pdf") {
                await loadPDFPreview(id, doc);
            } else if (
                [
                    "txt",
                    "html",
                    "md",
                    "css",
                    "js",
                    "json",
                    "xml",
                    "php",
                    "py",
                    "java",
                    "cpp",
                    "cs",
                    "sql",
                    "yaml",
                ].includes(fileType)
            ) {
                await loadCodePreview(id, doc);
            } else {
                loadDefaultPreview(doc);
            }

            openPreviewModal();
        }
    } catch (error) {
        console.error("Error previewing document:", error);
        showNotification(
            "error",
            window.translations?.error_loading_preview ||
                "Error loading preview",
        );
    }
}

async function loadImagePreview(id, doc) {
    const renderedContent = document.getElementById("preview-rendered-content");
    if (renderedContent) {
        renderedContent.innerHTML = `
            <div class="flex items-center justify-center w-full h-full p-4 bg-gray-100">
                <img src="/dashboard/file-manager/${id}/preview" class="max-w-full max-h-full object-contain" alt="${doc.file_name}">
            </div>
        `;
    }

    // Hide code tab for images
    const codeTab = document.getElementById("tab-code");
    if (codeTab) codeTab.style.display = "none";
}

async function loadPDFPreview(id, doc) {
    const renderedContent = document.getElementById("preview-rendered-content");
    if (renderedContent) {
        renderedContent.innerHTML = `
            <iframe src="/dashboard/file-manager/${id}/preview" class="w-full h-full border-0"></iframe>
        `;
    }

    // Hide code tab for PDFs
    const codeTab = document.getElementById("tab-code");
    if (codeTab) codeTab.style.display = "none";
}

async function loadCodePreview(id, doc) {
    try {
        const contentRes = await fetch(`/dashboard/file-manager/${id}/content`);
        const contentData = await contentRes.json();

        if (contentData.success) {
            const content = contentData.content;
            const fileType = doc.file_type.toLowerCase();

            // Show code tab
            const codeTab = document.getElementById("tab-code");
            if (codeTab) codeTab.style.display = "block";

            // Load rendered view based on file type
            const renderedContent = document.getElementById(
                "preview-rendered-content",
            );
            if (renderedContent) {
                // Executable languages - show output
                const executionLanguage = normalizeExecutableLanguage(fileType);

                if (canExecuteLanguage(fileType)) {
                    renderedContent.innerHTML = `
                        <div class="flex flex-col h-full">
                            <div class="flex items-center justify-between px-6 py-4 bg-gray-100 border-b">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-terminal text-gray-600"></i>
                                    <span class="font-semibold text-gray-700">Program Output</span>
                                </div>
                                <button onclick="executePreviewCode('${executionLanguage}')" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-semibold">
                                    <i class="fa-solid fa-play mr-2"></i>Run Code
                                </button>
                            </div>
                            <div class="flex-1 p-6 bg-white overflow-auto">
                                <div id="preview-output" class="font-mono text-sm">
                                    <div class="text-gray-400 italic">
                                        <i class="fa-solid fa-info-circle mr-2"></i>
                                        Click "Run Code" to execute and see the output
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    // Store content for execution
                    window.previewCodeContent = content;
                } else if (fileType === "html") {
                    // HTML - render the page
                    renderedContent.innerHTML =
                        '<iframe id="html-render-frame" class="w-full h-full border-0"></iframe>';
                    const iframe = document.getElementById("html-render-frame");
                    if (iframe) {
                        const iframeDoc =
                            iframe.contentDocument ||
                            iframe.contentWindow.document;
                        iframeDoc.open();
                        iframeDoc.write(content);
                        iframeDoc.close();
                    }
                } else if (fileType === "md" || fileType === "markdown") {
                    // Markdown - render formatted
                    renderedContent.innerHTML = `<div class="prose prose-sm max-w-none p-6 bg-white">${convertMarkdownToHTML(content)}</div>`;
                } else if (fileType === "json") {
                    // JSON - formatted view
                    try {
                        const formatted = JSON.stringify(
                            JSON.parse(content),
                            null,
                            2,
                        );
                        renderedContent.innerHTML = `
                            <div class="p-6 bg-white">
                                <div class="mb-4 flex items-center gap-2 text-sm text-gray-600">
                                    <i class="fa-solid fa-check-circle text-green-600"></i>
                                    Valid JSON
                                </div>
                                <pre class="p-4 text-sm font-mono text-gray-800 bg-gray-50 rounded-lg whitespace-pre-wrap">${escapeHtml(formatted)}</pre>
                            </div>
                        `;
                    } catch (e) {
                        renderedContent.innerHTML = `
                            <div class="p-6 bg-white">
                                <div class="mb-4 flex items-center gap-2 text-sm text-red-600">
                                    <i class="fa-solid fa-exclamation-circle"></i>
                                    Invalid JSON: ${e.message}
                                </div>
                                <pre class="p-4 text-sm font-mono text-gray-800 bg-gray-50 rounded-lg whitespace-pre-wrap">${escapeHtml(content)}</pre>
                            </div>
                        `;
                    }
                } else if (fileType === "css") {
                    // CSS - show with sample elements
                    renderedContent.innerHTML = `
                        <div class="p-6 bg-white">
                            <div class="mb-4 text-sm text-gray-600">
                                <i class="fa-solid fa-palette mr-2"></i>
                                CSS Preview - Styles applied to sample elements
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <style>${content}</style>
                                <div class="space-y-6">
                                    <div class="sample-element">
                                        <h1>Heading 1</h1>
                                        <h2>Heading 2</h2>
                                        <h3>Heading 3</h3>
                                        <p>This is a paragraph with <a href="#">a link</a>, <strong>bold text</strong>, and <em>italic text</em>.</p>
                                        <button class="btn">Button</button>
                                        <ul>
                                            <li>List item 1</li>
                                            <li>List item 2</li>
                                            <li>List item 3</li>
                                        </ul>
                                        <div class="box">A div element</div>
                                        <span class="badge">Badge</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                } else if (fileType === "xml") {
                    // XML - formatted tree view
                    renderedContent.innerHTML = `
                        <div class="p-6 bg-white">
                            <div class="mb-4 text-sm text-gray-600">
                                <i class="fa-solid fa-code mr-2"></i>
                                XML Document
                            </div>
                            <pre class="p-4 text-sm font-mono text-gray-800 bg-gray-50 rounded-lg whitespace-pre-wrap">${escapeHtml(content)}</pre>
                        </div>
                    `;
                } else {
                    // Plain text or other code files
                    renderedContent.innerHTML = `
                        <div class="p-6 bg-white">
                            <pre class="text-sm font-mono text-gray-800 whitespace-pre-wrap leading-relaxed">${escapeHtml(content)}</pre>
                        </div>
                    `;
                }
            }

            // Initialize Monaco for code view
            setTimeout(() => {
                initMonaco(() => {
                    if (previewEditor) {
                        previewEditor.dispose();
                    }

                    const container = document.getElementById(
                        "monaco-preview-editor",
                    );
                    if (container) {
                        container.innerHTML = "";
                        previewEditor = createMonacoEditor(
                            "monaco-preview-editor",
                            {
                                value: content,
                                language:
                                    extToLanguage[fileType] || "plaintext",
                                theme: "custom-dark",
                                readOnly: true,
                            },
                        );
                    }
                });
            }, 100);
        }
    } catch (error) {
        console.error("Error loading code preview:", error);
        const renderedContent = document.getElementById(
            "preview-rendered-content",
        );
        if (renderedContent) {
            renderedContent.innerHTML = `
                <div class="flex items-center justify-center w-full h-full p-8">
                    <div class="text-center">
                        <i class="fa-solid fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                        <p class="text-gray-700">Error loading preview</p>
                    </div>
                </div>
            `;
        }
    }
}

// Execute code in preview
async function executePreviewCode(language) {
    const outputDiv = document.getElementById("preview-output");
    if (!outputDiv || !window.previewCodeContent) return;

    const code = window.previewCodeContent;
    if (!canExecuteLanguage(language)) {
        outputDiv.innerHTML = `<div class="text-red-600"><i class="fa-solid fa-times-circle mr-2"></i>${window.translations?.language_not_supported || "Language not supported"}: "${language}"</div>`;
        return;
    }

    outputDiv.innerHTML = `
        <div class="flex items-center gap-2 text-blue-600">
            <i class="fa-solid fa-spinner fa-spin"></i>
            <span>${window.translations?.executing_code || "Executing code..."}</span>
        </div>
    `;

    try {
        const result = await executeCodeRequest(language, code);
        const output = result.output || "";
        const stderr = result.stderr || "";

        if (stderr) {
            outputDiv.innerHTML = `
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-red-600 font-semibold">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        <span>Error:</span>
                    </div>
                    <pre class="text-red-700 whitespace-pre-wrap">${escapeHtml(stderr)}</pre>
                </div>
            `;
        } else if (output) {
            outputDiv.innerHTML = `
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-green-600 font-semibold mb-2">
                        <i class="fa-solid fa-check-circle"></i>
                        <span>${window.translations?.program_output || "Output"}:</span>
                    </div>
                    <pre class="text-gray-800 whitespace-pre-wrap">${escapeHtml(output)}</pre>
                </div>
            `;
        } else {
            outputDiv.innerHTML = `
                <div class="text-gray-600 italic">
                    <i class="fa-solid fa-info-circle mr-2"></i>
                    ${window.translations?.no_output || "Program executed successfully with no output."}
                </div>
            `;
        }
    } catch (error) {
        outputDiv.innerHTML = `
            <div class="text-red-600">
                <i class="fa-solid fa-times-circle mr-2"></i>
                Error executing code: ${escapeHtml(error.message)}
            </div>
        `;
    }
}

function loadDefaultPreview(doc) {
    const renderedContent = document.getElementById("preview-rendered-content");
    if (renderedContent) {
        renderedContent.innerHTML = `
            <div class="flex flex-col items-center justify-center w-full h-full p-8 text-center">
                <i class="fa-solid fa-file text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">${doc.file_name}</h3>
                <p class="text-gray-500 mb-4">${window.translations?.preview_not_available || "Preview not available for this file type"}</p>
                <a href="/dashboard/file-manager/${doc.id}/download" class="px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    <i class="fa-solid fa-download mr-2"></i> ${window.translations?.download_file || "Download File"}
                </a>
            </div>
        `;
    }

    // Hide code tab
    const codeTab = document.getElementById("tab-code");
    if (codeTab) codeTab.style.display = "none";
}

function switchPreviewTab(tab) {
    currentPreviewTab = tab;

    const renderedView = document.getElementById("preview-rendered");
    const codeView = document.getElementById("preview-code");
    const renderedTab = document.getElementById("tab-rendered");
    const codeTab = document.getElementById("tab-code");

    if (tab === "rendered") {
        if (renderedView) renderedView.classList.remove("hidden");
        if (codeView) codeView.classList.add("hidden");
        if (renderedTab) renderedTab.classList.add("active");
        if (codeTab) codeTab.classList.remove("active");
    } else {
        if (renderedView) renderedView.classList.add("hidden");
        if (codeView) codeView.classList.remove("hidden");
        if (renderedTab) renderedTab.classList.remove("active");
        if (codeTab) codeTab.classList.add("active");

        // Layout Monaco editor
        if (previewEditor) {
            setTimeout(() => previewEditor.layout(), 100);
        }
    }
}

function openPreviewModal() {
    document.getElementById("preview-modal").classList.remove("hidden");
    switchPreviewTab("rendered");
}

function closePreviewModal() {
    document.getElementById("preview-modal").classList.add("hidden");

    // Dispose Monaco editor
    if (previewEditor) {
        previewEditor.dispose();
        previewEditor = null;
    }

    // Reset fullscreen
    if (isPreviewFullscreen) {
        togglePreviewFullscreen();
    }

    currentPreviewDocument = null;
}

function togglePreviewFullscreen() {
    const modal = document.getElementById("preview-modal");
    const modalContent = document.getElementById("preview-modal-content");
    const fullscreenIcon = document.getElementById("preview-fullscreen-icon");

    if (!modal || !modalContent || !fullscreenIcon) return;

    isPreviewFullscreen = !isPreviewFullscreen;

    if (isPreviewFullscreen) {
        // Fullscreen mode
        modalContent.classList.remove("inset-4", "rounded-xl");
        modalContent.style.position = "fixed";
        modalContent.style.inset = "0";
        fullscreenIcon.classList.remove("fa-expand");
        fullscreenIcon.classList.add("fa-compress");
    } else {
        // Normal mode
        modalContent.classList.add("inset-4", "rounded-xl");
        modalContent.style.position = "";
        modalContent.style.inset = "";
        fullscreenIcon.classList.remove("fa-compress");
        fullscreenIcon.classList.add("fa-expand");
    }

    // Resize Monaco editor if in code view
    if (previewEditor && currentPreviewTab === "code") {
        setTimeout(() => previewEditor.layout(), 100);
    }
}

async function saveEditedDocument() {
    if (!currentEditDocId) return;

    // Get content from Monaco editor or fallback textarea
    const fallbackTextarea = document.getElementById("edit-file-fallback-textarea");
    const content = editEditor
        ? editEditor.getValue()
        : (fallbackTextarea ? fallbackTextarea.value : "");

    const btn = document.querySelector(
        '#edit-modal button[onclick="saveEditedDocument()"]',
    );
    if (!btn) return;

    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

    try {
        const response = await fetch(
            `/dashboard/file-manager/${currentEditDocId}/save`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": window.csrfToken,
                    Accept: "application/json",
                },
                body: JSON.stringify({ content }),
            },
        );

        const data = await response.json();

        if (data.success) {
            closeEditModal();
            showNotification(
                "success",
                window.translations?.save_success ||
                    "Document saved successfully!",
            );
        } else {
            showNotification("error", data.message || "Error saving document");
        }
    } catch (error) {
        console.error("Error saving document:", error);
        showNotification(
            "error",
            window.translations?.error_saving || "Error saving document",
        );
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function downloadDocument(id) {
    window.location.href = `/dashboard/file-manager/${id}/download`;
}

// ========== DELETE OPERATIONS ==========

function showDeleteModal(type, id) {
    deleteTarget = { type, id };

    const titleEl = document.getElementById("delete-modal-title");
    const msgEl = document.getElementById("delete-modal-message");

    if (type === "folder") {
        if (titleEl)
            titleEl.textContent =
                window.translations?.confirm_delete_folder || "Delete Folder";
        if (msgEl)
            msgEl.textContent =
                window.translations?.folder_delete_warning || "Are you sure?";
    } else {
        if (titleEl)
            titleEl.textContent =
                window.translations?.confirm_delete_file || "Delete File";
        if (msgEl)
            msgEl.textContent =
                window.translations?.file_delete_warning || "Are you sure?";
    }

    document.getElementById("delete-modal").classList.remove("hidden");
}

async function confirmDelete() {
    if (!deleteTarget.type || !deleteTarget.id) {
        closeDeleteModal();
        return;
    }

    const btn = document.querySelector(
        '#delete-modal button[onclick="confirmDelete()"]',
    );
    if (!btn) return;

    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

    try {
        const url =
            deleteTarget.type === "folder"
                ? `/dashboard/folders/${deleteTarget.id}`
                : `/dashboard/file-manager/${deleteTarget.id}`;

        const response = await fetch(url, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": window.csrfToken,
                Accept: "application/json",
            },
        });

        const data = await response.json();

        if (data.success) {
            closeDeleteModal();
            location.reload();
        } else {
            showNotification("error", data.message || "Error deleting");
        }
    } catch (error) {
        console.error("Error:", error);
        showNotification(
            "error",
            window.translations?.error_deleting || "Error deleting",
        );
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

// ========== DRAG AND DROP ==========

let draggedItem = null;

function handleDragStart(event) {
    draggedItem = {
        type: event.currentTarget.dataset.type,
        id: event.currentTarget.dataset.id,
        name: event.currentTarget.dataset.name,
    };

    event.currentTarget.classList.add("dragging");
    event.dataTransfer.effectAllowed = "move";
    event.dataTransfer.setData("text/html", event.currentTarget.innerHTML);

    // Add visual feedback
    event.currentTarget.style.opacity = "0.5";
}

function handleDragEnd(event) {
    event.currentTarget.classList.remove("dragging");
    event.currentTarget.style.opacity = "1";

    // Remove drag-over class from all items
    document.querySelectorAll(".folder-card").forEach((card) => {
        card.classList.remove("drag-over");
    });

    draggedItem = null;
}

function handleDragOver(event) {
    if (!draggedItem) return;

    event.preventDefault();
    event.dataTransfer.dropEffect = "move";

    const target = event.currentTarget;
    const targetType = target.dataset.type;
    const targetId = target.dataset.id;

    // Only allow dropping on folders, not on the dragged item itself
    if (targetType === "folder" && targetId !== draggedItem.id) {
        target.classList.add("drag-over");
    }

    return false;
}

function handleDragLeave(event) {
    event.currentTarget.classList.remove("drag-over");
}

async function handleDrop(event) {
    event.stopPropagation();
    event.preventDefault();

    const target = event.currentTarget;
    target.classList.remove("drag-over");

    if (!draggedItem) return;

    const targetType = target.dataset.type;
    const targetId = target.dataset.id;

    // Only allow dropping on folders
    if (targetType !== "folder") {
        return;
    }

    // Don't allow dropping on itself
    if (draggedItem.type === "folder" && draggedItem.id === targetId) {
        return;
    }

    // Perform the move directly without confirmation
    const targetName = target.dataset.name;
    const itemName = draggedItem.name;
    const itemTypeText = draggedItem.type === "folder" ? "folder" : "file";

    // Show loading notification
    showNotification(
        "info",
        `${window.translations?.moving || "Moving"} ${itemTypeText}...`,
    );

    try {
        let url, method;

        if (draggedItem.type === "folder") {
            // Move folder
            url = `/dashboard/folders/${draggedItem.id}/move`;
            method = "PATCH";
        } else {
            // Move document
            url = `/dashboard/file-manager/${draggedItem.id}/move`;
            method = "PATCH";
        }

        const response = await fetch(url, {
            method: method,
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": window.csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify({
                parent_id: targetId,
                folder_id: targetId,
            }),
        });

        const data = await response.json();

        if (data.success) {
            // Show success message
            showNotification(
                "success",
                `${itemName} ${window.translations?.moved_to || "moved to"} ${targetName}`,
            );

            // Reload page after a short delay
            setTimeout(() => {
                location.reload();
            }, 500);
        } else {
            showNotification("error", data.message || "Error moving item");
        }
    } catch (error) {
        console.error("Error moving item:", error);
        showNotification("error", "Error moving item");
    }
}

// Show notification
function showNotification(type, message) {
    const notification = document.createElement("div");

    let bgColor, icon;
    if (type === "success") {
        bgColor = "bg-green-600";
        icon = "fa-check-circle";
    } else if (type === "error") {
        bgColor = "bg-red-600";
        icon = "fa-exclamation-circle";
    } else if (type === "info") {
        bgColor = "bg-blue-600";
        icon = "fa-info-circle";
    } else {
        bgColor = "bg-gray-600";
        icon = "fa-bell";
    }

    notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-semibold transition-all transform translate-x-full ${bgColor}`;
    notification.innerHTML = `
        <i class="fa-solid ${icon} mr-2"></i>
        ${message}
    `;

    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.style.transform = "translateX(0)";
    }, 10);

    // Remove after 3 seconds (except for info which is shorter)
    const duration = type === "info" ? 1500 : 3000;
    setTimeout(() => {
        notification.style.opacity = "0";
        notification.style.transform = "translateX(100%)";
        setTimeout(() => {
            if (notification.parentNode) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, duration);
}

// ========== BREADCRUMB DROP ZONE ==========

function handleBreadcrumbDragOver(event) {
    if (!draggedItem) return;

    event.preventDefault();
    event.stopPropagation();
    event.dataTransfer.dropEffect = "move";

    event.currentTarget.classList.add("drag-over");
    return false;
}

function handleBreadcrumbDragLeave(event) {
    event.currentTarget.classList.remove("drag-over");
}

async function handleBreadcrumbDrop(event) {
    event.stopPropagation();
    event.preventDefault();

    const target = event.currentTarget;
    target.classList.remove("drag-over");

    if (!draggedItem) return;

    const targetFolderId = target.dataset.folderId || null;
    const itemName = draggedItem.name;
    const itemTypeText = draggedItem.type === "folder" ? "folder" : "file";

    // Get target folder name
    let targetName = targetFolderId ? target.textContent.trim() : "Root";

    // Show loading notification
    showNotification("info", `Moving ${itemTypeText}...`);

    try {
        let url, method;

        if (draggedItem.type === "folder") {
            // Move folder
            url = `/dashboard/folders/${draggedItem.id}/move`;
            method = "PATCH";
        } else {
            // Move document
            url = `/dashboard/file-manager/${draggedItem.id}/move`;
            method = "PATCH";
        }

        const response = await fetch(url, {
            method: method,
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": window.csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify({
                parent_id: targetFolderId,
                folder_id: targetFolderId,
            }),
        });

        const data = await response.json();

        if (data.success) {
            // Show success message
            showNotification("success", `${itemName} moved to ${targetName}`);

            // Reload page after a short delay
            setTimeout(() => {
                location.reload();
            }, 500);
        } else {
            showNotification("error", data.message || "Error moving item");
        }
    } catch (error) {
        console.error("Error moving item:", error);
        showNotification("error", "Error moving item");
    }
}

// ========== GRID DROP ZONE ==========

function handleGridDragOver(event) {
    if (!draggedItem) return;

    // Only allow drop if we're not over a folder card
    const target = event.target;
    const folderCard = target.closest(".folder-card");

    if (folderCard) {
        // Let the folder card handle it
        return;
    }

    event.preventDefault();
    event.stopPropagation();
    event.dataTransfer.dropEffect = "move";

    const grid = document.getElementById("items-grid");
    if (grid) {
        grid.classList.add("drag-over-grid");
    }

    return false;
}

function handleGridDragLeave(event) {
    // Only remove if we're leaving the grid entirely
    const relatedTarget = event.relatedTarget;
    const grid = document.getElementById("items-grid");

    if (!grid) return;

    // Check if we're still inside the grid
    if (!relatedTarget || !grid.contains(relatedTarget)) {
        grid.classList.remove("drag-over-grid");
    }
}

async function handleGridDrop(event) {
    event.stopPropagation();
    event.preventDefault();

    const grid = document.getElementById("items-grid");
    if (grid) {
        grid.classList.remove("drag-over-grid");
    }

    if (!draggedItem) return;

    // Get current folder ID from the page
    const currentFolderId = window.currentFolderId || null;

    const itemName = draggedItem.name;
    const itemTypeText = draggedItem.type === "folder" ? "folder" : "file";
    const targetName = currentFolderId ? "current folder" : "Root";

    // Show loading notification
    showNotification("info", `Moving ${itemTypeText}...`);

    try {
        let url, method;

        if (draggedItem.type === "folder") {
            // Move folder
            url = `/dashboard/folders/${draggedItem.id}/move`;
            method = "PATCH";
        } else {
            // Move document
            url = `/dashboard/file-manager/${draggedItem.id}/move`;
            method = "PATCH";
        }

        const response = await fetch(url, {
            method: method,
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": window.csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify({
                parent_id: currentFolderId,
                folder_id: currentFolderId,
            }),
        });

        const data = await response.json();

        if (data.success) {
            // Show success message
            showNotification("success", `${itemName} moved to ${targetName}`);

            // Reload page after a short delay
            setTimeout(() => {
                location.reload();
            }, 500);
        } else {
            showNotification("error", data.message || "Error moving item");
        }
    } catch (error) {
        console.error("Error moving item:", error);
        showNotification("error", "Error moving item");
    }
}

// ========== FOLDER NAVIGATION ==========

function loadFolder(folderId) {
    window.location.href = `${window.routes.documents}?folder=${folderId}`;
}

// ========== CONTEXT MENUS ==========

function getContextMenuElement() {
    return document.getElementById("file-manager-context-menu");
}

function hideContextMenu() {
    const menu = getContextMenuElement();
    if (!menu) return;

    menu.classList.add("hidden");
    menu.innerHTML = "";
}

function getDocumentCard(documentId) {
    return document.querySelector(
        `.folder-card[data-type="document"][data-id="${documentId}"]`,
    );
}

function isDocumentEditable(documentId) {
    const fileType = getDocumentCard(documentId)?.dataset.fileType || "";
    return editableTypes.includes(fileType.toLowerCase());
}

function renderContextMenuItems(items) {
    const menu = getContextMenuElement();
    if (!menu) return;

    menu.innerHTML = items
        .map((item) => {
            if (item.divider) {
                return '<div class="my-2 border-t border-gray-100"></div>';
            }

            return `
                <button type="button"
                        class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        data-context-action="${item.action}"
                        style="${item.disabled ? "opacity: 0.5; cursor: not-allowed;" : ""}"
                        ${item.disabled ? "disabled" : ""}>
                    <i class="fa-solid ${item.icon} w-4 text-[#00838f]"></i>
                    <span class="flex-1" style="text-align: start;">${item.label}</span>
                </button>
            `;
        })
        .join("");

    menu.querySelectorAll("[data-context-action]").forEach((button) => {
        button.addEventListener("click", function () {
            if (this.disabled) {
                return;
            }

            handleContextMenuAction(this.dataset.contextAction);
        });
    });
}

function openContextMenu(event, items, state = {}) {
    const menu = getContextMenuElement();
    if (!menu) return;

    event.preventDefault();
    event.stopPropagation();

    contextMenuState = {
        scope: state.scope || "grid",
        type: state.type || null,
        id: state.id || null,
    };

    renderContextMenuItems(items);

    menu.style.left = `${event.clientX}px`;
    menu.style.top = `${event.clientY}px`;
    menu.classList.remove("hidden");

    const rect = menu.getBoundingClientRect();
    const maxLeft = window.innerWidth - rect.width - 8;
    const maxTop = window.innerHeight - rect.height - 8;
    const safeLeft = Math.max(8, Math.min(event.clientX, maxLeft));
    const safeTop = Math.max(8, Math.min(event.clientY, maxTop));

    menu.style.left = `${safeLeft}px`;
    menu.style.top = `${safeTop}px`;
}

function handleContextMenuAction(action) {
    hideContextMenu();

    switch (action) {
        case "grid-create-folder":
            openCreateFolderModal();
            break;
        case "grid-create-file":
            openCreateFileModal();
            break;
        case "grid-upload":
            openUploadModal();
            break;
        case "grid-manage-access":
            openBulkAccessModal();
            break;
        case "grid-reload":
            location.reload();
            break;
        case "folder-open":
            loadFolder(contextMenuState.id);
            break;
        case "folder-download":
            window.location.href = `/dashboard/folders/${contextMenuState.id}/download`;
            break;
        case "folder-access":
            selectItem("folder", contextMenuState.id);
            openAccessModal();
            break;
        case "folder-delete":
            selectItem("folder", contextMenuState.id);
            showDeleteModal("folder", contextMenuState.id);
            break;
        case "document-preview":
            selectItem("document", contextMenuState.id);
            previewDocument(contextMenuState.id);
            break;
        case "document-edit":
            selectItem("document", contextMenuState.id);
            editDocument(contextMenuState.id);
            break;
        case "document-download":
            downloadDocument(contextMenuState.id);
            break;
        case "document-access":
            selectItem("document", contextMenuState.id);
            openDocumentAccessModal();
            break;
        case "document-delete":
            selectItem("document", contextMenuState.id);
            showDeleteModal("document", contextMenuState.id);
            break;
    }
}

function showGridContextMenu(event) {
    if (event.target.closest(".folder-card")) {
        return;
    }

    openContextMenu(
        event,
        [
            {
                action: "grid-create-folder",
                label:
                    window.translations?.context_create_folder ||
                    "Create Folder",
                icon: "fa-folder-plus",
            },
            {
                action: "grid-create-file",
                label:
                    window.translations?.context_create_file || "Create File",
                icon: "fa-file-circle-plus",
            },
            {
                action: "grid-upload",
                label:
                    window.translations?.context_upload_file || "Upload File",
                icon: "fa-upload",
            },
            { divider: true },
            {
                action: "grid-manage-access",
                label:
                    window.translations?.context_manage_access ||
                    "Manage Access",
                icon: "fa-users",
            },
            {
                action: "grid-reload",
                label:
                    window.translations?.context_reload_page ||
                    "Reload Page",
                icon: "fa-rotate-right",
            },
        ],
        { scope: "grid" },
    );
}

function showFolderMenu(folderId, event) {
    selectItem("folder", folderId);

    openContextMenu(
        event,
        [
            {
                action: "folder-open",
                label:
                    window.translations?.context_open_folder || "Open Folder",
                icon: "fa-folder-open",
            },
            {
                action: "folder-download",
                label:
                    window.translations?.context_download_folder ||
                    "Download Folder",
                icon: "fa-download",
            },
            {
                action: "folder-access",
                label:
                    window.translations?.context_manage_access ||
                    "Manage Access",
                icon: "fa-user-lock",
            },
            { divider: true },
            {
                action: "folder-delete",
                label: window.translations?.context_delete || "Delete",
                icon: "fa-trash",
            },
        ],
        { scope: "item", type: "folder", id: folderId },
    );
}

function showDocumentMenu(documentId, event) {
    selectItem("document", documentId);

    openContextMenu(
        event,
        [
            {
                action: "document-preview",
                label:
                    window.translations?.context_preview_file ||
                    "Preview File",
                icon: "fa-eye",
            },
            {
                action: "document-edit",
                label:
                    window.translations?.context_edit_file || "Edit File",
                icon: "fa-pen-to-square",
                disabled: !isDocumentEditable(documentId),
            },
            {
                action: "document-download",
                label:
                    window.translations?.context_download_file || "Download",
                icon: "fa-download",
            },
            {
                action: "document-access",
                label:
                    window.translations?.context_manage_access ||
                    "Manage Access",
                icon: "fa-user-lock",
            },
            { divider: true },
            {
                action: "document-delete",
                label: window.translations?.context_delete || "Delete",
                icon: "fa-trash",
            },
        ],
        { scope: "item", type: "document", id: documentId },
    );
}

// ========== FOLDER ACCESS ==========

async function loadFolderAccess(folderId) {
    try {
        const response = await fetch(`/dashboard/folders/${folderId}/access`);
        const data = await response.json();

        if (data.success) {
            accessUsers = (data.access || []).map((user) => ({
                user_id: user.user_id,
                id: user.user_id,
                name: user.name,
                email: user.email,
                avatar: user.avatar,
                permission: user.permission || "view",
            }));
            renderAccessUsers();
        }
    } catch (error) {
        console.error("Error loading folder access:", error);
    }
}

async function loadDocumentAccess(documentId) {
    try {
        const response = await fetch(
            `/dashboard/file-manager/${documentId}/access`,
        );
        const data = await response.json();

        if (data.success) {
            accessUsers = (data.users || []).map((user) => ({
                user_id: user.user_id,
                id: user.user_id,
                name: user.name,
                email: user.email,
                avatar: user.avatar,
                permission: user.permission || "view",
            }));
            renderAccessUsers();
        }
    } catch (error) {
        console.error("Error loading document access:", error);
    }
}

function renderAccessUsers() {
    const container = document.getElementById("selected-users");
    if (!container) return;

    let html = accessUsers
        .map(
            (user) => `
        <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-4 py-3 pr-3">
            <img src="${user.avatar || "/images/default-avatar.png"}"
                 alt="${user.name}"
                 class="w-10 h-10 rounded-full border-2 border-white shadow-sm flex-shrink-0">
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-gray-900 text-sm">${user.name}</div>
                <div class="text-xs text-gray-500 truncate">${user.email}</div>
            </div>
            <button type="button"
                    onclick="removeAccessUser(${user.user_id || user.id})"
                    class="flex-shrink-0 w-8 h-8 text-gray-400 hover:text-red-500 transition flex items-center justify-center">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
    `,
        )
        .join("");

    container.innerHTML = html;
}

function removeAccessUser(userId) {
    accessUsers = accessUsers.filter((u) => u.id !== userId);
    renderAccessUsers();
}

async function saveAccess() {
    if (!selectedItem.id) return;

    const url =
        selectedItem.type === "folder"
            ? `/dashboard/folders/${selectedItem.id}/access`
            : `/dashboard/file-manager/${selectedItem.id}/access`;

    try {
        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": window.csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify({
                users: accessUsers.map((u) => ({
                    user_id: u.user_id || u.id,
                    permission: u.permission || "view",
                })),
            }),
        });

        const data = await response.json();

        if (data.success) {
            closeAccessModal();
            showNotification(
                "success",
                window.translations?.access_updated ||
                    "Access updated successfully!",
            );
        } else {
            showNotification("error", data.message || "Error updating access");
        }
    } catch (error) {
        console.error("Error saving access:", error);
        showNotification(
            "error",
            window.translations?.error_updating_access ||
                "Error updating access",
        );
    }
}

// User search for access modal
let searchTimeout = null;

function setupUserSearch() {
    const searchInput = document.getElementById("user-search");
    const resultsContainer = document.getElementById("user-search-results");

    if (!searchInput || !resultsContainer) return;

    searchInput.addEventListener("input", function () {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            resultsContainer.classList.add("hidden");
            return;
        }

        searchTimeout = setTimeout(async () => {
            try {
                const response = await fetch(
                    `/dashboard/users/search?q=${encodeURIComponent(query)}`,
                );
                const data = await response.json();

                if (data.success && data.users.length > 0) {
                    resultsContainer.innerHTML = data.users
                        .map(
                            (user) => `
                        <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer flex items-center gap-3 border-b border-gray-100 last:border-0"
                             onclick="addAccessUser(${JSON.stringify(user).replace(/"/g, "&quot;")})">
                            <img src="${user.avatar || "/images/default-avatar.png"}"
                                 alt="${user.name}"
                                 class="w-10 h-10 rounded-full border-2 border-gray-200 flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-gray-900 text-sm">${user.name}</div>
                                <div class="text-xs text-gray-500 truncate">${user.email}</div>
                            </div>
                        </div>
                    `,
                        )
                        .join("");
                    resultsContainer.classList.remove("hidden");
                } else {
                    resultsContainer.innerHTML =
                        '<div class="px-4 py-3 text-sm text-gray-500 text-center">No users found</div>';
                    resultsContainer.classList.remove("hidden");
                }
            } catch (error) {
                console.error("Error searching users:", error);
            }
        }, 300);
    });
}

function addAccessUser(user) {
    // Check if user already added
    if (accessUsers.find((u) => u.user_id === user.id || u.id === user.id)) {
        return;
    }

    accessUsers.push({
        user_id: user.id,
        id: user.id,
        name: user.name,
        email: user.email,
        avatar: user.avatar,
        permission: "view",
    });

    renderAccessUsers();

    // Clear search
    const searchInput = document.getElementById("user-search");
    const resultsContainer = document.getElementById("user-search-results");
    if (searchInput) searchInput.value = "";
    if (resultsContainer) resultsContainer.classList.add("hidden");
}

// ========== FILE ICON HELPER ==========

function getFileIconSvg(fileType) {
    const icons = {
        pdf: '<i class="fa-solid fa-file-pdf text-red-500 text-4xl"></i>',
        doc: '<i class="fa-solid fa-file-word text-blue-500 text-4xl"></i>',
        docx: '<i class="fa-solid fa-file-word text-blue-500 text-4xl"></i>',
        xls: '<i class="fa-solid fa-file-excel text-green-500 text-4xl"></i>',
        xlsx: '<i class="fa-solid fa-file-excel text-green-500 text-4xl"></i>',
        ppt: '<i class="fa-solid fa-file-powerpoint text-orange-500 text-4xl"></i>',
        pptx: '<i class="fa-solid fa-file-powerpoint text-orange-500 text-4xl"></i>',
        jpg: '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        jpeg: '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        png: '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        gif: '<i class="fa-solid fa-file-image text-purple-500 text-4xl"></i>',
        txt: '<i class="fa-solid fa-file-lines text-gray-500 text-4xl"></i>',
        html: '<i class="fa-brands fa-html5 text-orange-600 text-4xl"></i>',
        css: '<i class="fa-brands fa-css3 text-blue-600 text-4xl"></i>',
        js: '<i class="fa-brands fa-js text-yellow-500 text-4xl"></i>',
        py: '<i class="fa-brands fa-python text-blue-500 text-4xl"></i>',
        php: '<i class="fa-brands fa-php text-indigo-600 text-4xl"></i>',
        md: '<i class="fa-brands fa-markdown text-gray-700 text-4xl"></i>',
        json: '<i class="fa-solid fa-file-code text-yellow-600 text-4xl"></i>',
        xml: '<i class="fa-solid fa-file-code text-green-600 text-4xl"></i>',
        zip: '<i class="fa-solid fa-file-zipper text-yellow-600 text-4xl"></i>',
        rar: '<i class="fa-solid fa-file-zipper text-purple-600 text-4xl"></i>',
    };

    return (
        icons[fileType.toLowerCase()] ||
        '<i class="fa-solid fa-file text-gray-400 text-4xl"></i>'
    );
}

// ========== EVENT LISTENERS ==========

document.addEventListener("DOMContentLoaded", function () {
    // File input handling for upload
    const dropZone = document.getElementById("drop-zone");
    const fileInput = document.getElementById("file-input");
    const fileName = document.getElementById("file-name");

    if (dropZone && fileInput) {
        dropZone.addEventListener("click", () => fileInput.click());
        dropZone.addEventListener("dragover", (e) => {
            e.preventDefault();
            dropZone.classList.add("border-[#00838f]", "bg-[#00838f]/5");
        });
        dropZone.addEventListener("dragleave", () => {
            dropZone.classList.remove("border-[#00838f]", "bg-[#00838f]/5");
        });
        dropZone.addEventListener("drop", (e) => {
            e.preventDefault();
            dropZone.classList.remove("border-[#00838f]", "bg-[#00838f]/5");
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                if (fileName)
                    fileName.textContent = e.dataTransfer.files[0].name;
            }
        });
        fileInput.addEventListener("change", () => {
            if (fileInput.files.length && fileName) {
                fileName.textContent = fileInput.files[0].name;
            }
        });
    }

    // Color selection for folders
    document.querySelectorAll('input[name="color"]').forEach((input) => {
        input.addEventListener("change", function () {
            document.querySelectorAll('input[name="color"]').forEach((i) => {
                i.nextElementSibling.classList.remove("ring-2");
            });
            this.nextElementSibling.classList.add("ring-2");
        });
    });

    // ESC key to exit fullscreen
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            if (isFullscreen) toggleFullscreenModal();
            if (isEditFullscreen) toggleEditFullscreen();
            hideContextMenu();
        }
    });

    document.addEventListener("click", function (e) {
        const menu = getContextMenuElement();
        if (menu && !menu.classList.contains("hidden") && !menu.contains(e.target)) {
            hideContextMenu();
        }
    });

    window.addEventListener("resize", () => {
        hideContextMenu();
        layoutEditorSoon(createEditor);
        layoutEditorSoon(editEditor);
    });
    window.addEventListener("scroll", hideContextMenu, true);

    // Create Folder Form
    const createFolderForm = document.getElementById("create-folder-form");
    if (createFolderForm) {
        createFolderForm.addEventListener("submit", async function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                const response = await fetch(window.routes.foldersStore, {
                    method: "POST",
                    body: formData,
                    headers: { Accept: "application/json" },
                });

                const data = await response.json();
                if (data.success) {
                    closeCreateFolderModal();
                    location.reload();
                } else {
                    showNotification(
                        "error",
                        data.message ||
                            window.translations?.folder_create_error ||
                            "Error creating folder",
                    );
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            } catch (error) {
                console.error("Error:", error);
                showNotification(
                    "error",
                    window.translations?.folder_create_error ||
                        "Error creating folder",
                );
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    }

    // Upload Form
    const uploadForm = document.getElementById("upload-form");
    if (uploadForm) {
        uploadForm.addEventListener("submit", async function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const btn = document.getElementById("upload-btn");

            // Debug: Log folder_id being sent
            console.log(
                "Uploading file with folder_id:",
                formData.get("folder_id"),
            );

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                const response = await fetch(window.routes.documentsUpload, {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": window.csrfToken,
                        Accept: "application/json",
                    },
                });
                const data = await response.json();
                if (data.success) {
                    closeUploadModal();
                    location.reload();
                } else {
                    showNotification(
                        "error",
                        data.message ||
                            window.translations?.file_upload_error ||
                            "Error uploading file",
                    );
                }
            } catch (error) {
                console.error("Error:", error);
            } finally {
                btn.disabled = false;
                btn.innerHTML =
                    (window.translations && window.translations.upload) ||
                    "Upload";
            }
        });
    }

    // Create File Form with Monaco
    const createFileForm = document.getElementById("create-file-form");
    const createFileSubmitBtn = document.querySelector(
        'button[form="create-file-form"]',
    );

    // Function to handle file creation
    async function handleCreateFile() {
        const submitBtn = document.querySelector(
            'button[form="create-file-form"]',
        );
        const originalText = submitBtn ? submitBtn.innerHTML : "";

        const langSelect = document.getElementById("language-select");
        const selectedType = langSelect ? langSelect.value : "plaintext";

        // Get content from Monaco or fallback textarea
        const fallbackTextarea = document.getElementById("create-file-fallback-textarea");
        const content = createEditor
            ? createEditor.getValue()
            : (fallbackTextarea ? fallbackTextarea.value : "");

        const fileNameInput = document.getElementById("file-name-input");
        const fileNameValue = fileNameInput
            ? fileNameInput.value.trim()
            : "untitled";

        // Validate file name
        if (!fileNameValue) {
            showNotification(
                "error",
                window.translations?.enter_file_name ||
                    "Please enter a file name",
            );
            if (fileNameInput) fileNameInput.focus();
            return;
        }

        // Map Monaco language to file extension
        const langToExt = {
            html: "html",
            css: "css",
            javascript: "js",
            typescript: "ts",
            python: "py",
            cpp: "cpp",
            csharp: "cs",
            java: "java",
            php: "php",
            json: "json",
            xml: "xml",
            sql: "sql",
            yaml: "yaml",
            markdown: "md",
            plaintext: "txt",
            shell: "sh",
        };

        const fileType = langToExt[selectedType] || "txt";
        const normalizedName = normalizeFileBaseName(fileNameValue, fileType);

        if (!normalizedName) {
            showNotification(
                "error",
                window.translations?.enter_file_name ||
                    "Please enter a file name",
            );
            if (fileNameInput) fileNameInput.focus();
            return;
        }

        const formData = new FormData();
        formData.append("_token", window.csrfToken);
        formData.append("name", normalizedName);
        formData.append("type", fileType);
        formData.append("content", content);

        const folderIdInput = document.querySelector(
            '#create-file-form input[name="folder_id"]',
        );
        if (folderIdInput && folderIdInput.value) {
            formData.append("folder_id", folderIdInput.value);
            console.log("Creating file with folder_id:", folderIdInput.value);
        } else {
            console.log("Creating file without folder_id (root level)");
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin"></i> Creating...';
        }

        try {
            const response = await fetch(window.routes.documentsCreate, {
                method: "POST",
                body: formData,
                headers: { Accept: "application/json" },
            });

            const data = await response.json();

            if (data.success) {
                closeCreateFileModal();
                location.reload();
            } else {
                showNotification(
                    "error",
                    data.message ||
                        window.translations?.file_create_error ||
                        "Error creating file",
                );
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            }
        } catch (error) {
            console.error("Error:", error);
            showNotification(
                "error",
                window.translations?.file_create_error || "Error creating file",
            );
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }
    }

    // Listen for form submit
    if (createFileForm) {
        createFileForm.addEventListener("submit", function (e) {
            e.preventDefault();
            handleCreateFile();
        });
    }

    // Also listen for button click (in case form attribute doesn't trigger submit)
    if (createFileSubmitBtn) {
        createFileSubmitBtn.addEventListener("click", function (e) {
            e.preventDefault();
            handleCreateFile();
        });
    }

    if (createFileModal) {
        createFileModal.addEventListener("click", function (e) {
            // Only close if clicking directly on the modal container (backdrop)
            if (e.target === createFileModal) {
                closeCreateFileModal();
            }
        });
    }

    if (editModal) {
        editModal.addEventListener("click", function (e) {
            // Only close if clicking directly on the modal container (backdrop)
            if (e.target === editModal) {
                closeEditModal();
            }
        });
    }

    // Setup user search for access modal
    setupUserSearch();
});

// ========== BULK ACCESS MANAGEMENT ==========

let bulkSelectedItems = { folders: [], documents: [] };
let bulkAccessUsers = [];

function openBulkAccessModal() {
    document.getElementById("bulk-access-modal").classList.remove("hidden");
    bulkSelectedItems = { folders: [], documents: [] };
    bulkAccessUsers = [];
    updateSelectedItemsCount();
    setupBulkUserSearch();
}

function closeBulkAccessModal() {
    document.getElementById("bulk-access-modal").classList.add("hidden");
    bulkSelectedItems = { folders: [], documents: [] };
    bulkAccessUsers = [];

    // Uncheck all checkboxes
    document
        .querySelectorAll('#bulk-items-list input[type="checkbox"]')
        .forEach((cb) => (cb.checked = false));

    // Clear search
    const searchInput = document.getElementById("bulk-user-search");
    if (searchInput) searchInput.value = "";

    const resultsContainer = document.getElementById(
        "bulk-user-search-results",
    );
    if (resultsContainer) resultsContainer.classList.add("hidden");

    // Clear users
    const usersContainer = document.getElementById("bulk-selected-users");
    if (usersContainer) {
        usersContainer.innerHTML =
            '<p class="text-sm text-gray-400 text-center py-8">' +
            (window.translations?.no_users_selected || "No users selected") +
            "</p>";
    }
}

function toggleItemSelection(checkbox) {
    const type = checkbox.dataset.type;
    const id = parseInt(checkbox.value);

    if (checkbox.checked) {
        if (type === "folder") {
            if (!bulkSelectedItems.folders.includes(id)) {
                bulkSelectedItems.folders.push(id);
            }
        } else {
            if (!bulkSelectedItems.documents.includes(id)) {
                bulkSelectedItems.documents.push(id);
            }
        }
    } else {
        if (type === "folder") {
            bulkSelectedItems.folders = bulkSelectedItems.folders.filter(
                (fid) => fid !== id,
            );
        } else {
            bulkSelectedItems.documents = bulkSelectedItems.documents.filter(
                (did) => did !== id,
            );
        }
    }

    updateSelectedItemsCount();
}

function updateSelectedItemsCount() {
    const count =
        bulkSelectedItems.folders.length + bulkSelectedItems.documents.length;
    const countEl = document.getElementById("selected-items-count");
    if (countEl) countEl.textContent = count;
}

function filterItems(query) {
    const rows = document.querySelectorAll("#bulk-items-list .item-row");
    const searchTerm = query.toLowerCase();

    rows.forEach((row) => {
        const name = row.dataset.name;
        if (name.includes(searchTerm)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}

function toggleBulkUserPicker() {
    const resultsContainer = document.getElementById(
        "bulk-user-search-results",
    );

    if (!resultsContainer) return;

    if (!resultsContainer.classList.contains("hidden")) {
        resultsContainer.classList.add("hidden");
        return;
    }

    showBulkUserPicker();
}

function showBulkUserPicker() {
    const searchInput = document.getElementById("bulk-user-search");
    if (!searchInput) return;

    loadBulkUserOptions(searchInput.value.trim());
    searchInput.focus();
}

async function loadBulkUserOptions(query = "") {
    const resultsContainer = document.getElementById(
        "bulk-user-search-results",
    );

    if (!resultsContainer) return;

    resultsContainer.innerHTML =
        '<div class="px-4 py-3 text-sm text-gray-500 text-center">' +
        (window.translations?.loading || "Loading...") +
        "</div>";
    resultsContainer.classList.remove("hidden");

    try {
        const response = await fetch(
            `/dashboard/users/search?q=${encodeURIComponent(query)}`,
        );
        const data = await response.json();

        if (!data.success) {
            throw new Error("Unable to load users");
        }

        renderBulkUserOptions(data.users || [], query);
    } catch (error) {
        console.error("Error searching users:", error);
        resultsContainer.innerHTML =
            '<div class="px-4 py-3 text-sm text-gray-500 text-center">' +
            (window.translations?.no_users_found || "No users found") +
            "</div>";
    }
}

function renderBulkUserOptions(users, query = "") {
    const resultsContainer = document.getElementById(
        "bulk-user-search-results",
    );

    if (!resultsContainer) return;

    const availableUsers = users.filter(
        (user) => !bulkAccessUsers.some((selectedUser) => selectedUser.id === user.id),
    );

    if (availableUsers.length === 0) {
        resultsContainer.innerHTML =
            '<div class="px-4 py-3 text-sm text-gray-500 text-center">' +
            (window.translations?.no_users_found || "No users found") +
            "</div>";
        resultsContainer.classList.remove("hidden");
        return;
    }

    resultsContainer.innerHTML = availableUsers
        .map(
            (user) => `
                <button type="button"
                        class="w-full px-4 py-3 hover:bg-gray-50 cursor-pointer flex items-center gap-3 border-b border-gray-100 last:border-0 text-left"
                        onclick="addBulkAccessUser(${JSON.stringify(user).replace(/"/g, "&quot;")})">
                    <img src="${user.avatar || "/images/default-avatar.png"}"
                         alt="${user.name}"
                         class="w-10 h-10 rounded-full border-2 border-gray-200 flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 text-sm">${user.name}</div>
                        <div class="text-xs text-gray-500 truncate">${user.email}</div>
                    </div>
                    <i class="fa-solid fa-plus text-[#00838f]"></i>
                </button>
            `,
        )
        .join("");

    resultsContainer.classList.remove("hidden");
}

function setupBulkUserSearch() {
    const searchInput = document.getElementById("bulk-user-search");
    const pickerContainer = document.getElementById("bulk-user-picker");
    const resultsContainer = document.getElementById(
        "bulk-user-search-results",
    );

    if (!searchInput || !resultsContainer || !pickerContainer) return;

    if (searchInput.dataset.bulkSearchBound === "true") {
        return;
    }

    searchInput.dataset.bulkSearchBound = "true";

    let searchTimeout = null;

    searchInput.addEventListener("focus", function () {
        if (resultsContainer.classList.contains("hidden")) {
            showBulkUserPicker();
        }
    });

    searchInput.addEventListener("input", function () {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        searchTimeout = setTimeout(() => {
            loadBulkUserOptions(query);
        }, 250);
    });

    document.addEventListener("click", function (event) {
        if (!pickerContainer.contains(event.target)) {
            resultsContainer.classList.add("hidden");
        }
    });
}

function addBulkAccessUser(user) {
    // Check if user already added
    if (bulkAccessUsers.find((u) => u.id === user.id)) {
        return;
    }

    bulkAccessUsers.push({
        id: user.id,
        name: user.name,
        email: user.email,
        avatar: user.avatar,
    });

    renderBulkAccessUsers();

    const searchInput = document.getElementById("bulk-user-search");
    if (searchInput) {
        loadBulkUserOptions(searchInput.value.trim());
        searchInput.focus();
    }
}

function removeBulkAccessUser(userId) {
    bulkAccessUsers = bulkAccessUsers.filter((u) => u.id !== userId);
    renderBulkAccessUsers();

    const resultsContainer = document.getElementById(
        "bulk-user-search-results",
    );
    const searchInput = document.getElementById("bulk-user-search");

    if (
        resultsContainer &&
        searchInput &&
        !resultsContainer.classList.contains("hidden")
    ) {
        loadBulkUserOptions(searchInput.value.trim());
    }
}

function renderBulkAccessUsers() {
    const container = document.getElementById("bulk-selected-users");
    if (!container) return;

    if (bulkAccessUsers.length === 0) {
        container.innerHTML =
            '<p class="text-sm text-gray-400 text-center py-8">' +
            (window.translations?.no_users_selected || "No users selected") +
            "</p>";
        return;
    }

    container.innerHTML = bulkAccessUsers
        .map(
            (user) => `
        <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-4 py-3 pr-3">
            <img src="${user.avatar || "/images/default-avatar.png"}"
                 alt="${user.name}"
                 class="w-10 h-10 rounded-full border-2 border-white shadow-sm flex-shrink-0">
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-gray-900 text-sm">${user.name}</div>
                <div class="text-xs text-gray-500 truncate">${user.email}</div>
            </div>
            <button type="button"
                    onclick="removeBulkAccessUser(${user.id})"
                    class="flex-shrink-0 w-8 h-8 text-gray-400 hover:text-red-500 transition flex items-center justify-center">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
    `,
        )
        .join("");
}

async function saveBulkAccess() {
    if (
        bulkSelectedItems.folders.length === 0 &&
        bulkSelectedItems.documents.length === 0
    ) {
        showNotification(
            "error",
            window.translations?.select_items_first ||
                "Please select at least one item",
        );
        return;
    }

    if (bulkAccessUsers.length === 0) {
        showNotification(
            "error",
            window.translations?.select_users_first ||
                "Please select at least one user",
        );
        return;
    }

    try {
        const userIds = bulkAccessUsers.map((u) => u.id);

        // Share folders
        for (const folderId of bulkSelectedItems.folders) {
            const response = await fetch(
                `/dashboard/folders/${folderId}/access`,
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": window.csrfToken,
                        Accept: "application/json",
                    },
                    body: JSON.stringify({
                        users: userIds.map((id) => ({
                            user_id: id,
                            permission: "view",
                        })),
                    }),
                },
            );

            if (!response.ok) {
                throw new Error("Failed to share folder");
            }
        }

        // Share documents
        for (const documentId of bulkSelectedItems.documents) {
            const response = await fetch(
                `/dashboard/file-manager/${documentId}/access`,
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": window.csrfToken,
                        Accept: "application/json",
                    },
                    body: JSON.stringify({
                        users: userIds.map((id) => ({
                            user_id: id,
                            permission: "view",
                        })),
                    }),
                },
            );

            if (!response.ok) {
                throw new Error("Failed to share document");
            }
        }

        closeBulkAccessModal();
        showNotification(
            "success",
            window.translations?.access_updated ||
                "Access updated successfully!",
        );

        // Reload page to show updated shared status
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        console.error("Error saving bulk access:", error);
        showNotification(
            "error",
            window.translations?.error_updating_access ||
                "Error updating access",
        );
    }
}
