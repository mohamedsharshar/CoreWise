<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>HR & Admin Login - HR Genie</title>
    
    
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">
    <link rel="shortcut icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/logo.svg')); ?>">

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

        .security-badge {
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
            box-shadow: 0 4px 15px rgba(0, 131, 143, 0.3);
        }

        .hr-card {
            background: white;
            border: 2px solid #0d7e8c;
        }

        .input-field {
            background: white;
            border: 1px solid #cbd5e1;
            color: #1f2937;
        }

        .input-field:focus {
            border-color: #0d7e8c;
            box-shadow: 0 0 0 3px rgba(13, 126, 140, 0.1);
        }

        .btn-hr {
            background: linear-gradient(135deg, #0d7e8c 0%, #0a6270 100%);
            box-shadow: 0 4px 15px rgba(13, 126, 140, 0.3);
        }

        .btn-hr:hover {
            background: linear-gradient(135deg, #0a6270 0%, #006064 100%);
            box-shadow: 0 6px 20px rgba(13, 126, 140, 0.4);
        }

        .warning-text {
            color: #00838f;
        }

        .icon-glow {
            filter: drop-shadow(0 0 8px rgba(0, 131, 143, 0.4));
        }

        /* Disable right-click */
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
    </style>

    <script>
        // Disable F12, Ctrl+Shift+I, Ctrl+U
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || 
                (e.ctrlKey && e.shiftKey && e.key === 'I') ||
                (e.ctrlKey && e.key === 'u')) {
                e.preventDefault();
                return false;
            }
        });

        // Disable right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            return false;
        });
    </script>
</head>
<body class="custom-bg flex items-center justify-center p-4 relative overflow-x-hidden">

    <!-- Main Card Container -->
    <div class="w-full max-w-[550px] my-8">

        <!-- Security Badge -->
        <div class="security-badge text-white text-center py-3 px-6 rounded-t-[30px] mb-0">
            <div class="flex items-center justify-center gap-2">
                <i class="fa-solid fa-shield-halved text-2xl icon-glow"></i>
                <div>
                    <p class="font-bold text-lg">HR & ADMIN ACCESS ONLY</p>
                    <p class="text-xs opacity-90">Authorized Personnel Only</p>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="hr-card rounded-b-[30px] shadow-2xl p-8">

            <!-- Logo Section -->
            <div class="flex justify-center mb-6">
                <div class="text-center">
                    <img src="/images/logo.png" alt="HR Genie" class="h-16 mx-auto">
                </div>
            </div>

            <!-- Title -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-[#006064] mb-1">طھط³ط¬ظٹظ„ ط¯ط®ظˆظ„ ط§ظ„ط¥ط¯ط§ط±ط©</h1>
                <p class="text-sm text-[#00838f] font-medium">HR & Admin Portal</p>
            </div>

            <!-- Warning Message -->
            <div class="bg-[#e0f2f1] border border-[#00838f] rounded-lg p-3 mb-6">
                <div class="flex items-start gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-[#00838f] mt-1"></i>
                    <div class="text-xs text-[#006064]">
                        <p class="font-bold mb-1"><i class="fa-solid fa-triangle-exclamation ml-1"></i> تحذير أمني</p>
                        <p>ط¬ظ…ظٹط¹ ظ…ط­ط§ظˆظ„ط§طھ ط§ظ„ط¯ط®ظˆظ„ ظٹطھظ… طھط³ط¬ظٹظ„ظ‡ط§ ظˆظ…ط±ط§ظ‚ط¨طھظ‡ط§. ط§ظ„ظˆطµظˆظ„ ط؛ظٹط± ط§ظ„ظ…طµط±ط­ ط¨ظ‡ ظٹط¹طھط¨ط± ط§ظ†طھظ‡ط§ظƒط§ظ‹ ط£ظ…ظ†ظٹط§ظ‹.</p>
                    </div>
                </div>
            </div>

            <!-- Session Status -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Error Messages -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <p><?php echo e($error); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="<?php echo e(route('hr.login.submit')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-[#00695c] mb-1">
                        <i class="fa-regular fa-envelope <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                        ط§ظ„ط¨ط±ظٹط¯ ط§ظ„ط¥ظ„ظƒطھط±ظˆظ†ظٹ
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3'); ?> flex items-center pointer-events-none">
                            <i class="fa-regular fa-envelope text-[#00838f]"></i>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo e(old('email')); ?>"
                            class="input-field block w-full <?php echo e(app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3'); ?> py-2.5 rounded-lg focus:outline-none transition text-sm"
                            placeholder="admin@company.com"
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

                <!-- Password -->
                <div class="mb-2">
                    <label for="password" class="block text-sm font-semibold text-[#00695c] mb-1">
                        <i class="fa-solid fa-lock <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                        ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3'); ?> flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-[#00838f]"></i>
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="input-field block w-full <?php echo e(app()->getLocale() == 'ar' ? 'pr-10 pl-10' : 'pl-10 pr-10'); ?> py-2.5 rounded-lg focus:outline-none transition text-sm"
                            placeholder="â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢"
                            required>
                        <!-- Eye Toggle -->
                        <div class="absolute inset-y-0 <?php echo e(app()->getLocale() == 'ar' ? 'left-0 pl-3' : 'right-0 pr-3'); ?> flex items-center cursor-pointer" onclick="togglePassword()">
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

                <!-- Remember Me -->
                <div class="flex items-center mb-6">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-[#0d7e8c] focus:ring-[#0d7e8c]">
                    <label for="remember" class="<?php echo e(app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2'); ?> text-sm text-gray-600">طھط°ظƒط±ظ†ظٹ</label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="btn-hr w-full text-white font-bold py-3 px-4 rounded-lg transition duration-200 ease-in-out mb-4">
                    <i class="fa-solid fa-right-to-bracket <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    طھط³ط¬ظٹظ„ ط§ظ„ط¯ط®ظˆظ„
                </button>
            </form>

            <!-- Security Info -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="text-xs text-gray-500 space-y-2">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-[#00838f]"></i>
                        <span>IP: <span class="warning-text font-mono font-semibold"><?php echo e(request()->ip()); ?></span></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-clock text-[#00838f]"></i>
                        <span><?php echo e(now()->format('Y-m-d H:i:s')); ?></span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Card Footer -->
        <div class="bg-[#e0f2f1] border-t border-gray-200 px-6 py-3 rounded-b-[30px] flex flex-wrap justify-between items-center text-xs text-gray-500">
            <!-- Left Links -->
            <div class="flex gap-3 mb-2 sm:mb-0">
                <a href="<?php echo e(route('terms')); ?>" class="hover:text-[#0d7e8c]">ط§ظ„ط´ط±ظˆط·</a>
                <span>â€¢</span>
                <a href="<?php echo e(route('privacy')); ?>" class="hover:text-[#0d7e8c]">ط§ظ„ط®طµظˆطµظٹط©</a>
                <span>â€¢</span>
                <a href="<?php echo e(route('help')); ?>" class="hover:text-[#0d7e8c]">ط§ظ„ظ…ط³ط§ط¹ط¯ط©</a>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-4">
                <!-- Language Selector -->
                <div class="flex items-center gap-1 cursor-pointer hover:text-[#0d7e8c]">
                    <i class="fa-solid fa-globe"></i>
                    <select onchange="window.location.href='/locale/' + this.value" class="bg-transparent border-none text-xs cursor-pointer focus:outline-none">
                        <option value="ar" <?php echo e(app()->getLocale() == 'ar' ? 'selected' : ''); ?>>ط§ظ„ط¹ط±ط¨ظٹط©</option>
                        <option value="en" <?php echo e(app()->getLocale() == 'en' ? 'selected' : ''); ?>>English</option>
                        <option value="fr" <?php echo e(app()->getLocale() == 'fr' ? 'selected' : ''); ?>>Franأ§ais</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Copyright Footer -->
        <div class="bg-[#e0f2f1] text-[9px] text-center text-gray-400 pb-2 rounded-b-[30px]">
            آ© 2026 HR Genie. All rights reserved.
        </div>
    </div>

    <script>
        function togglePassword() {
            const field = document.getElementById('password');
            const eye = document.getElementById('password-eye');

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


<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\auth\hr-login.blade.php ENDPATH**/ ?>