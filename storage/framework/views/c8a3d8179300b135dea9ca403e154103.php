<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(__('auth.complete_registration_title')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Almarai', sans-serif;
        }
        .custom-bg {
            background: #defbfd;
            min-height: 100vh;
        }
    </style>
</head>
<body class="custom-bg flex items-center justify-center p-4">

    <div class="w-full max-w-[650px] bg-white rounded-[30px] shadow-2xl border-2 border-[#0d7e8c] relative overflow-hidden my-8">
        
        <div class="p-8 pb-4">
            <!-- Logo -->
            <div class="flex justify-center mb-2">
                <img src="/images/logo.png" alt="HR Genie" class="h-12">
            </div>

            <!-- Heading -->
            <div class="text-center mb-6">
                <div class="flex justify-center mb-3">
                    <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-check-circle text-3xl text-green-500"></i>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-[#006064] mb-1"><?php echo e(__('auth.complete_your_info')); ?></h1>
                <p class="text-sm text-[#00838f] font-medium"><?php echo e(__('auth.complete_registration_subtitle')); ?></p>
                <div class="mt-3 bg-[#e0f2f1] rounded-lg p-3">
                    <p class="text-xs text-gray-600">
                        <i class="fa-solid fa-envelope text-[#00838f]"></i> <?php echo e($email); ?>

                    </p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($company)): ?>
                        <p class="text-xs text-gray-600 mt-1">
                            <i class="fa-solid fa-building text-[#00838f]"></i> <?php echo e($company->name); ?>

                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div class="mb-4 bg-green-50 border-2 border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2">
                    <i class="fa-solid fa-check-circle"></i>
                    <span class="text-sm"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <div class="mb-4 bg-red-50 border-2 border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-2">
                    <i class="fa-solid fa-exclamation-circle"></i>
                    <span class="text-sm"><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Form -->
            <form method="POST" action="<?php echo e(route('register.store')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Row 1: First Name & Last Name -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <!-- First Name -->
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-[#00695c] mb-1"><?php echo e(__('auth.first_name')); ?></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3'); ?> flex items-center pointer-events-none">
                                <i class="fa-regular fa-user text-[#00838f]"></i>
                            </div>
                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                value="<?php echo e(old('first_name')); ?>"
                                class="block w-full <?php echo e(app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3'); ?> py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0d7e8c] focus:border-transparent placeholder-gray-300 text-sm"
                                placeholder="<?php echo e(__('auth.first_name_placeholder')); ?>"
                                required
                                autofocus>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Last Name -->
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-[#00695c] mb-1"><?php echo e(__('auth.last_name')); ?></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3'); ?> flex items-center pointer-events-none">
                                <i class="fa-solid fa-user-plus text-[#00838f] text-xs"></i>
                            </div>
                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                value="<?php echo e(old('last_name')); ?>"
                                class="block w-full <?php echo e(app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3'); ?> py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0d7e8c] focus:border-transparent placeholder-gray-300 text-sm"
                                placeholder="<?php echo e(__('auth.last_name_placeholder')); ?>"
                                required>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Username -->
                <div class="mb-4">
                    <label for="username" class="block text-sm font-semibold text-[#00695c] mb-1"><?php echo e(__('auth.username')); ?></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3'); ?> flex items-center pointer-events-none">
                            <i class="fa-regular fa-circle-user text-[#00838f]"></i>
                        </div>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?php echo e(old('username')); ?>"
                            class="block w-full <?php echo e(app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3'); ?> py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0d7e8c] focus:border-transparent placeholder-gray-300 text-sm"
                            placeholder="<?php echo e(__('auth.username_placeholder')); ?>"
                            required>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Password -->
                <div class="mb-2">
                    <label for="password" class="block text-sm font-semibold text-[#00695c] mb-1"><?php echo e(__('auth.password')); ?></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3'); ?> flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-[#00838f]"></i>
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="block w-full <?php echo e(app()->getLocale() == 'ar' ? 'pr-10 pl-10' : 'pl-10 pr-10'); ?> py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0d7e8c] focus:border-transparent placeholder-gray-300 text-sm"
                            placeholder="<?php echo e(__('auth.password_placeholder')); ?>"
                            required>
                        <!-- Eye Toggle -->
                        <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3'); ?> flex items-center cursor-pointer" onclick="togglePassword('password')">
                            <i class="fa-regular fa-eye-slash text-[#006064]" id="password-eye"></i>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <p class="text-xs text-gray-400 mb-6 <?php echo e(app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1'); ?>"><?php echo e(__('auth.password_min_length')); ?></p>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-[#0d7e8c] hover:bg-[#0a6270] text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-200 ease-in-out mb-4">
                    <?php echo e(__('auth.create_account_button')); ?>

                </button>

                <!-- Terms Text -->
                <div class="text-center text-xs text-gray-500 mb-2">
                    <?php echo e(__('auth.terms_agreement')); ?>

                    <a href="<?php echo e(route('terms')); ?>" class="text-[#0d7e8c] font-bold underline decoration-dotted"><?php echo e(__('auth.terms_of_service')); ?></a>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="bg-[#e0f2f1] text-[9px] text-center text-gray-400 py-2">
            <?php echo e(__('auth.copyright')); ?>

        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');

            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            } else {
                field.type = 'password';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            }
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/auth/complete-registration.blade.php ENDPATH**/ ?>