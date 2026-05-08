<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(__('auth.verify_otp_title')); ?></title>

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
        .otp-input {
            width: 50px;
            height: 60px;
            font-size: 24px;
            text-align: center;
            border: 2px solid #00838f;
            border-radius: 10px;
            margin: 0 5px;
        }
        .otp-input:focus {
            outline: none;
            border-color: #006064;
            box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        }
    </style>
</head>
<body class="custom-bg flex items-center justify-center p-4">

    <div class="w-full max-w-[500px] bg-white rounded-[30px] shadow-2xl border-2 border-[#0d7e8c] relative overflow-hidden my-8">
        
        <div class="p-8">
            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <img src="/images/logo.png" alt="HR Genie" class="h-12">
            </div>

            <!-- Icon -->
            <div class="flex justify-center mb-4">
                <div class="w-20 h-20 bg-[#e0f2f1] rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-envelope-open-text text-4xl text-[#00838f]"></i>
                </div>
            </div>

            <!-- Heading -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-[#006064] mb-2"><?php echo e(__('auth.verify_email')); ?></h1>
                <p class="text-sm text-gray-600">
                    <?php echo e(__('auth.otp_sent_to')); ?><br>
                    <span class="font-bold text-[#00838f]"><?php echo e(session('registration_email')); ?></span>
                </p>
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

            <!-- OTP Form -->
            <form method="POST" action="<?php echo e(route('register.verify.submit')); ?>" id="otp-form">
                <?php echo csrf_field(); ?>

                <div class="flex justify-center mb-6" dir="ltr">
                    <input type="text" maxlength="1" class="otp-input" id="otp-1" data-index="0" autocomplete="off">
                    <input type="text" maxlength="1" class="otp-input" id="otp-2" data-index="1" autocomplete="off">
                    <input type="text" maxlength="1" class="otp-input" id="otp-3" data-index="2" autocomplete="off">
                    <input type="text" maxlength="1" class="otp-input" id="otp-4" data-index="3" autocomplete="off">
                    <input type="text" maxlength="1" class="otp-input" id="otp-5" data-index="4" autocomplete="off">
                    <input type="text" maxlength="1" class="otp-input" id="otp-6" data-index="5" autocomplete="off">
                </div>

                <input type="hidden" name="otp" id="otp-value">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-xs text-center mb-4"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <button type="submit" class="w-full bg-[#0d7e8c] hover:bg-[#0a6270] text-white font-bold py-3 rounded-lg shadow-md transition mb-4">
                    <?php echo e(__('auth.verify_button')); ?>

                </button>
            </form>

            <!-- Resend OTP -->
            <div class="text-center">
                <p class="text-sm text-gray-600 mb-2"><?php echo e(__('auth.didnt_receive_code')); ?></p>
                <form method="POST" action="<?php echo e(route('register.resend-otp')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-[#00838f] font-bold hover:text-[#006064] text-sm">
                        <i class="fa-solid fa-rotate-right"></i> <?php echo e(__('auth.resend_code')); ?>

                    </button>
                </form>
            </div>

            <!-- Back to Register -->
            <div class="text-center mt-6">
                <a href="<?php echo e(route('register')); ?>" class="text-sm text-gray-500 hover:text-gray-700">
                    <i class="fa-solid fa-arrow-right"></i> <?php echo e(__('auth.back_to_register')); ?>

                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-[#e0f2f1] text-[9px] text-center text-gray-400 py-2">
            <?php echo e(__('auth.copyright')); ?>

        </div>
    </div>

    <script>
        // OTP Input Handler
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpValue = document.getElementById('otp-value');
        const form = document.getElementById('otp-form');

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                
                if (value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                
                updateOtpValue();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text').slice(0, 6);
                
                pastedData.split('').forEach((char, i) => {
                    if (otpInputs[i]) {
                        otpInputs[i].value = char;
                    }
                });
                
                updateOtpValue();
                
                if (pastedData.length === 6) {
                    form.submit();
                }
            });
        });

        function updateOtpValue() {
            const otp = Array.from(otpInputs).map(input => input.value).join('');
            otpValue.value = otp;
            
            if (otp.length === 6) {
                form.submit();
            }
        }

        // Focus first input on load
        otpInputs[0].focus();
    </script>

</body>
</html>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/auth/verify-otp.blade.php ENDPATH**/ ?>