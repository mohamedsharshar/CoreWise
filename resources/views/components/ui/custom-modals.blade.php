<!-- Custom Modals Wrapper -->
<div id="custom-modals-container" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Modal Panel -->
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <!-- Icon Alert -->
                        <div id="custom-modal-icon-alert" class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 hidden">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <!-- Icon Info -->
                        <div id="custom-modal-icon-info" class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10 hidden">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                        </div>
                        <!-- Content -->
                        <div class="mt-3 text-center sm:ml-4 sm:mr-4 sm:mt-0 sm:text-right w-full">
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="custom-modal-title">تنبيه</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 whitespace-pre-wrap" id="custom-modal-message"></p>
                            </div>
                            <div class="mt-4 hidden" id="custom-modal-input-container">
                                <input type="text" id="custom-modal-input" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="button" id="custom-modal-btn-confirm" class="inline-flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:mr-3 sm:w-auto">تأكيد</button>
                    <button type="button" id="custom-modal-btn-cancel" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto hidden">إلغاء</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Global functions to replace alert, confirm, prompt
    window.customAlert = function(message, title = 'تنبيه') {
        return new Promise((resolve) => {
            _showCustomModal('alert', title, message, null, () => {
                _hideCustomModal();
                resolve(true);
            });
        });
    };

    window.customConfirm = function(message, title = 'تأكيد') {
        return new Promise((resolve) => {
            _showCustomModal('confirm', title, message, null, (result) => {
                _hideCustomModal();
                resolve(result);
            });
        });
    };

    window.customPrompt = function(message, defaultValue = '', title = 'إدخال بيانات') {
        return new Promise((resolve) => {
            _showCustomModal('prompt', title, message, defaultValue, (result) => {
                _hideCustomModal();
                resolve(result);
            });
        });
    };

    // Replace native functions entirely so we don't have to change every single file if they use window.alert
    // However, since some code relies on synchronous execution of confirm/prompt, we cannot fully override the native ones.
    // We will just expose them so we can replace them in the specific files requested.
    
    function _showCustomModal(type, title, message, defaultValue, callback) {
        const container = document.getElementById('custom-modals-container');
        const titleEl = document.getElementById('custom-modal-title');
        const messageEl = document.getElementById('custom-modal-message');
        const inputContainer = document.getElementById('custom-modal-input-container');
        const inputEl = document.getElementById('custom-modal-input');
        const btnConfirm = document.getElementById('custom-modal-btn-confirm');
        const btnCancel = document.getElementById('custom-modal-btn-cancel');
        const iconAlert = document.getElementById('custom-modal-icon-alert');
        const iconInfo = document.getElementById('custom-modal-icon-info');

        // Reset
        inputContainer.classList.add('hidden');
        btnCancel.classList.add('hidden');
        iconAlert.classList.add('hidden');
        iconInfo.classList.add('hidden');
        
        btnConfirm.className = 'inline-flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:mr-3 sm:w-auto';

        // Set text
        titleEl.textContent = title;
        messageEl.textContent = message;

        // Configure based on type
        if (type === 'alert') {
            iconInfo.classList.remove('hidden');
        } else if (type === 'confirm') {
            iconAlert.classList.remove('hidden');
            btnCancel.classList.remove('hidden');
            btnConfirm.className = 'inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:mr-3 sm:w-auto';
        } else if (type === 'prompt') {
            iconInfo.classList.remove('hidden');
            btnCancel.classList.remove('hidden');
            inputContainer.classList.remove('hidden');
            inputEl.value = defaultValue || '';
            // Focus input after modal is shown
            setTimeout(() => inputEl.focus(), 100);
        }

        // Handlers
        btnConfirm.onclick = function() {
            if (type === 'prompt') {
                callback(inputEl.value);
            } else {
                callback(true);
            }
        };

        btnCancel.onclick = function() {
            if (type === 'prompt') {
                callback(null);
            } else {
                callback(false);
            }
        };

        // Show
        container.style.display = 'block';
    }

    function _hideCustomModal() {
        const container = document.getElementById('custom-modals-container');
        container.style.display = 'none';
    }
</script>
