<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>غير مصرح - 403</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full text-center">
            <!-- Icon -->
            <div class="mb-8">
                <div class="w-32 h-32 mx-auto bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-lock text-6xl text-red-500"></i>
                </div>
            </div>

            <!-- Error Code -->
            <h1 class="text-6xl font-black text-gray-800 mb-4">403</h1>
            
            <!-- Message -->
            <h2 class="text-2xl font-bold text-gray-800 mb-4">غير مصرح لك بالوصول</h2>
            <p class="text-gray-600 mb-8">
                <?php echo e($exception->getMessage() ?: 'عذراً، ليس لديك صلاحية للوصول إلى هذه الصفحة.'); ?>

            </p>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center justify-center gap-2 bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-xl font-bold transition">
                    <i class="fa-solid fa-arrow-right"></i>
                    العودة للوحة التحكم
                </a>
                <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-800 px-6 py-3 rounded-xl font-bold border-2 border-gray-200 transition">
                    <i class="fa-solid fa-house"></i>
                    الصفحة الرئيسية
                </a>
            </div>

            <!-- Help Text -->
            <p class="mt-8 text-sm text-gray-500">
                إذا كنت تعتقد أن هذا خطأ، يرجى التواصل مع قسم الموارد البشرية
            </p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/errors/403.blade.php ENDPATH**/ ?>