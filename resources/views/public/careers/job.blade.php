@extends('layouts.public')

@section('title', $job->title)

@section('content')

<!-- Header -->
<div class="custom-gradient-bg text-white py-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-4">
            <a href="{{ route('careers.index') }}" class="text-white hover:underline inline-flex items-center">
                <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('home.careers.back_to_jobs') }}
            </a>
        </div>
        <h1 class="text-4xl font-bold mb-2">{{ $job->title }}</h1>
        <p class="text-lg opacity-90">
            <i class="fa-solid fa-calendar {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
            {{ __('home.careers.published') }} {{ $job->created_at ? $job->created_at->diffForHumans() : __('home.careers.time_ago_fallback') }}
        </p>
    </div>
</div>

<!-- Job Details -->
<div class="max-w-4xl mx-auto px-4 py-12">

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <!-- Job Description -->
        <div class="p-8 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-file-lines text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('home.careers.job_description') }}
            </h2>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $job->description }}
            </div>
        </div>

        <!-- Job Requirements -->
        @if($job->requirements)
        <div class="p-8 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                <i class="fa-solid fa-list-check text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('home.careers.requirements') }}
            </h2>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $job->requirements }}
            </div>
        </div>
        @endif

        <!-- Apply Section -->
        <div class="p-8 custom-gradient-bg">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-white mb-3">{{ __('home.careers.interested_title') }}</h3>
                <p class="text-white opacity-90 mb-6">{{ __('home.careers.interested_desc') }}</p>

                <!-- Check Application Form -->
                <div id="checkApplicationForm" class="max-w-md mx-auto mb-6">
                    <label class="block text-sm font-bold text-white mb-2 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('home.careers.check_email_label') }}</label>
                    <div class="flex gap-2">
                        <input type="email" id="checkEmail" placeholder="example@email.com"
                            class="flex-1 px-4 py-3 border border-white/30 bg-white text-white placeholder-white rounded-lg focus:ring-2 focus:ring-white/50 focus:border-transparent">
                        <button onclick="checkApplication()" class="bg-white text-[#0a6270] px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </div>
                    <p class="text-xs text-white/80 mt-2 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('home.careers.check_email_note') }}</p>
                </div>

                <!-- Apply Button (Default) -->
                <div id="applyButtonContainer">
                    <a href="{{ route('public.apply', $job->id) }}" id="applyButton"
                        class="inline-block bg-white text-[#0a6270] px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition">
                        <i class="fa-solid fa-paper-plane {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.apply_for_job') }}
                    </a>
                </div>

                <!-- Edit Button (Hidden by default) -->
                <div id="editButtonContainer" class="hidden">
                    <button onclick="openEditModal()"
                        class="inline-block bg-gradient-to-r from-orange-500 to-orange-600 text-white px-8 py-4 rounded-lg font-bold text-lg hover:opacity-90 transition">
                        <i class="fa-solid fa-pen-to-square {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('home.careers.edit_application') }}
                    </button>
                    <p class="text-sm text-white mt-3">{{ __('home.careers.already_applied_edit') }}</p>
                </div>

                <!-- Cannot Edit Message (Hidden by default) -->
                <div id="cannotEditContainer" class="hidden">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 max-w-md mx-auto">
                        <i class="fa-solid fa-info-circle text-yellow-600 text-2xl mb-2"></i>
                        <p class="text-sm font-bold text-yellow-800 mb-1">{{ __('home.careers.already_applied') }}</p>
                        <p class="text-xs text-yellow-700" id="statusMessage"></p>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Toast Notification Container -->
<div id="toastContainer" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[9999] flex flex-col gap-2" style="direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }};"></div>

<!-- Edit Application Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden" style="display: none;">
    <div class="bg-white rounded-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-800">{{ __('home.careers.edit_your_application') }}</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>

        <form id="editApplicationForm" class="p-6" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="company_id" value="{{ \App\Models\Company::first()->id ?? 1 }}">
            <input type="hidden" name="position" value="{{ $job->title }}">
            <input type="hidden" name="job_id" value="{{ $job->id }}">
            <input type="hidden" id="editEmail" name="email">

            <!-- Name -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-user text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.full_name') }}
                    <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="editName" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-phone text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.phone_number') }}
                    <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="phone" id="editPhone" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
            </div>

            <!-- Resume -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-file-pdf text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.resume_optional') }}
                </label>
                <input type="file" name="resume" id="editResume" accept=".pdf,.doc,.docx"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1" id="currentResume"></p>
            </div>

            <!-- Cover Letter -->
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fa-solid fa-message text-teal-600 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.cover_letter_optional') }}
                </label>
                <textarea name="cover_letter" id="editCoverLetter" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 gradient-bg text-white px-6 py-3 rounded-lg font-bold hover:opacity-90 transition">
                    <i class="fa-solid fa-save {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('home.careers.save_changes') }}
                </button>
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                    {{ __('home.careers.cancel') }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const translations = {
        enter_email: @json(__('home.careers.enter_email')),
        not_applied_yet: @json(__('home.careers.not_applied_yet')),
        check_error: @json(__('home.careers.check_error')),
        update_success: @json(__('home.careers.update_success')),
        update_error: @json(__('home.careers.update_error')),
        current_resume: @json(__('home.careers.current_resume')),
        stage_prefix: @json(__('home.careers.stage_prefix')),
        cannot_edit_stage: @json(__('home.careers.cannot_edit_stage')),
        status_new: @json(__('home.careers.status_new')),
        status_reviewing: @json(__('home.careers.status_reviewing')),
        status_shortlisted: @json(__('home.careers.status_shortlisted')),
        status_interview: @json(__('home.careers.status_interview')),
        status_rejected: @json(__('home.careers.status_rejected')),
        status_hired: @json(__('home.careers.status_hired')),
    };

    let applicationData = null;

    async function checkApplication() {
        const email = document.getElementById('checkEmail').value;
        if (!email) {
            showMessage(translations.enter_email, 'warning');
            return;
        }

        try {
            const response = await fetch('{{ route("public.apply.check") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    email: email,
                    position: '{{ $job->title }}'
                })
            });

            const data = await response.json();

            if (data.exists) {
                applicationData = data.application;
                document.getElementById('applyButtonContainer').classList.add('hidden');

                if (data.can_edit) {
                    document.getElementById('editButtonContainer').classList.remove('hidden');
                    document.getElementById('cannotEditContainer').classList.add('hidden');
                } else {
                    document.getElementById('editButtonContainer').classList.add('hidden');
                    document.getElementById('cannotEditContainer').classList.remove('hidden');
                    document.getElementById('statusMessage').textContent = `${translations.stage_prefix}: ${getStatusText(data.status)}. ${translations.cannot_edit_stage}`;
                }
            } else {
                document.getElementById('applyButtonContainer').classList.remove('hidden');
                document.getElementById('editButtonContainer').classList.add('hidden');
                document.getElementById('cannotEditContainer').classList.add('hidden');
                showMessage(translations.not_applied_yet, 'info');
            }
        } catch (error) {
            console.error('Error:', error);
            showMessage(translations.check_error, 'error');
        }
    }

    function openEditModal() {
        if (!applicationData) return;

        document.getElementById('editName').value = applicationData.name;
        document.getElementById('editEmail').value = applicationData.email;
        document.getElementById('editPhone').value = applicationData.phone;
        document.getElementById('editCoverLetter').value = applicationData.cover_letter || '';

        if (applicationData.resume_name) {
            document.getElementById('currentResume').textContent = `${translations.current_resume}: ${applicationData.resume_name}`;
        }

        document.getElementById('editModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    document.getElementById('editApplicationForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        try {
            const response = await fetch('{{ route("public.apply.submit") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const data = await response.json();

            if (data.success) {
                showMessage(translations.update_success, 'success');
                setTimeout(() => {
                    closeEditModal();
                    location.reload();
                }, 1500);
            } else {
                showMessage(data.message || translations.update_error, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showMessage(translations.update_error, 'error');
        }
    });

    function getStatusText(status) {
        const statuses = {
            'new': translations.status_new,
            'reviewing': translations.status_reviewing,
            'shortlisted': translations.status_shortlisted,
            'interview': translations.status_interview,
            'rejected': translations.status_rejected,
            'hired': translations.status_hired
        };
        return statuses[status] || status;
    }

    function showMessage(message, type = 'info') {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');

        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            warning: 'bg-yellow-500',
            info: 'bg-blue-500'
        };

        const icons = {
            success: 'fa-check-circle',
            error: 'fa-times-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        toast.className = `${colors[type]} text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 min-w-[300px] animate-slide-down`;
        toast.innerHTML = `
        <i class="fa-solid ${icons[type]} text-xl"></i>
        <span class="flex-1">${message}</span>
        <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">
            <i class="fa-solid fa-times"></i>
        </button>
    `;

        container.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slide-up 0.3s ease-out';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
</script>

<style>
    .custom-gradient-bg {
        background: #0a6270;
    }

    .gradient-bg {
        background: #0a6270;
    }

    @keyframes slide-down {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slide-up {
        from {
            opacity: 1;
            transform: translateY(0);
        }

        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }

    .animate-slide-down {
        animation: slide-down 0.3s ease-out;
    }
</style>

@endsection