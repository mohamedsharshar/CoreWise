<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo e(__('auth.forgot_password_title')); ?> - HR Genie</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <!-- Google Fonts - Almarai -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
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
<body class="custom-bg flex items-center justify-center p-4 relative overflow-x-hidden">

    <!-- Main Card Container -->
    <div class="w-full max-w-[550px] bg-white rounded-[30px] shadow-2xl border-2 border-[#0d7e8c] relative overflow-hidden my-8">

        <!-- Form Content -->
        <div class="p-8 pb-4">

            <!-- Logo Section -->
            <div class="flex justify-center mb-2">
                <div class="text-center">
                    <img src="/images/logo.png" alt="HR Genie" class="h-12 mx-auto">
                </div>
            </div>

            <!-- Headings -->
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-[#006064] mb-1"><?php echo e(__('auth.forgot_password_title')); ?></h1>
                <p class="text-sm text-[#00838f] font-medium"><?php echo e(__('auth.forgot_password_text')); ?></p>
            </div>

            <!-- Session Status -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Laravel Form Start -->
            <form method="POST" action="<?php echo e(route('password.email')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Email -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-semibold text-[#00695c] mb-1"><?php echo e(__('auth.email')); ?></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3'); ?> flex items-center pointer-events-none">
                            <i class="fa-regular fa-envelope text-[#00838f]"></i>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo e(old('email')); ?>"
                            class="block w-full <?php echo e(app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3'); ?> py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0d7e8c] focus:border-transparent placeholder-gray-300 text-sm"
                            placeholder="<?php echo e(__('auth.email_placeholder')); ?>"
                            required
                            autofocus>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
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

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-[#0d7e8c] hover:bg-[#0a6270] text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-200 ease-in-out mb-4">
                    <?php echo e(__('auth.email_reset_link')); ?>

                </button>

                <!-- Back to Login Link -->
                <div class="text-center text-sm font-medium text-gray-600 mb-4">
                    <a href="<?php echo e(route('login')); ?>" class="text-[#0d7e8c] hover:text-[#0a6270] font-medium">
                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                        <?php echo e(__('auth.login')); ?>

                    </a>
                </div>
            </form>
        </div>

        <!-- Card Footer -->
        <div class="bg-[#e0f2f1] border-t border-gray-200 px-6 py-3 flex flex-wrap justify-between items-center text-xs text-gray-500">
            <!-- Left Links -->
            <div class="flex gap-3 mb-2 sm:mb-0">
                <a href="<?php echo e(route('terms')); ?>" class="hover:text-[#0d7e8c]"><?php echo e(__('auth.terms')); ?></a>
                <span>•</span>
                <a href="<?php echo e(route('privacy')); ?>" class="hover:text-[#0d7e8c]"><?php echo e(__('auth.privacy')); ?></a>
                <span>•</span>
                <a href="<?php echo e(route('help')); ?>" class="hover:text-[#0d7e8c]"><?php echo e(__('auth.help')); ?></a>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-4">
                <!-- Language Selector -->
                <div class="flex items-center gap-1 cursor-pointer hover:text-[#0d7e8c]">
                    <i class="fa-solid fa-globe"></i>
                    <select onchange="window.location.href='/locale/' + this.value" class="bg-transparent border-none text-xs cursor-pointer focus:outline-none">
                        <option value="ar" <?php echo e(app()->getLocale() == 'ar' ? 'selected' : ''); ?>>العربية</option>
                        <option value="en" <?php echo e(app()->getLocale() == 'en' ? 'selected' : ''); ?>>English</option>
                        <option value="fr" <?php echo e(app()->getLocale() == 'fr' ? 'selected' : ''); ?>>Français</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Copyright Footer -->
        <div class="bg-[#e0f2f1] text-[9px] text-center text-gray-400 pb-2">
            <?php echo e(__('auth.copyright')); ?>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\auth\forgot-password.blade.php ENDPATH**/ ?>