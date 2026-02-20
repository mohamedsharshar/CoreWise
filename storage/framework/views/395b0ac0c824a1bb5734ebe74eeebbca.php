<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شكراً لك - HR Genie</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap');
        
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #00838f 0%, #00acc1 100%);
        }
        
        .success-animation {
            animation: scaleIn 0.5s ease-out;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>
<body class="bg-gray-50">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-2xl w-full">
            
            <!-- Success Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-12 text-center success-animation">
                
                <!-- Success Icon -->
                <div class="w-24 h-24 mx-auto mb-6 rounded-full gradient-bg flex items-center justify-center">
                    <i class="fa-solid fa-check text-5xl text-white"></i>
                </div>
                
                <!-- Title -->
                <h1 class="text-4xl font-bold text-gray-800 mb-4">
                    تم استلام طلبك بنجاح!
                </h1>
                
                <!-- Message -->
                <p class="text-xl text-gray-600 mb-8">
                    شكراً لتقديمك على الوظيفة. تم تحليل سيرتك الذاتية باستخدام الذكاء الاصطناعي.
                </p>
                
                <!-- Info Boxes -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-teal-50 rounded-xl p-4">
                        <i class="fa-solid fa-robot text-3xl text-teal-600 mb-2"></i>
                        <p class="text-sm text-gray-700 font-bold">تحليل تلقائي</p>
                        <p class="text-xs text-gray-500">بالذكاء الاصطناعي</p>
                    </div>
                    
                    <div class="bg-blue-50 rounded-xl p-4">
                        <i class="fa-solid fa-ranking-star text-3xl text-blue-600 mb-2"></i>
                        <p class="text-sm text-gray-700 font-bold">ترتيب تلقائي</p>
                        <p class="text-xs text-gray-500">حسب المهارات</p>
                    </div>
                    
                    <div class="bg-purple-50 rounded-xl p-4">
                        <i class="fa-solid fa-bell text-3xl text-purple-600 mb-2"></i>
                        <p class="text-sm text-gray-700 font-bold">إشعار فوري</p>
                        <p class="text-xs text-gray-500">لفريق HR</p>
                    </div>
                </div>
                
                <!-- Next Steps -->
                <div class="bg-gradient-to-r from-teal-50 to-blue-50 rounded-xl p-6 mb-8 text-right">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        <i class="fa-solid fa-list-check text-teal-600 ml-2"></i>
                        الخطوات القادمة:
                    </h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-teal-600 mt-1"></i>
                            <span>سيقوم فريق الموارد البشرية بمراجعة طلبك</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-teal-600 mt-1"></i>
                            <span>سيتم التواصل معك عبر البريد الإلكتروني أو الهاتف</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-teal-600 mt-1"></i>
                            <span>يرجى متابعة بريدك الإلكتروني بانتظام</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo e(route('home')); ?>" 
                       class="gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                        <i class="fa-solid fa-home ml-2"></i>
                        العودة للصفحة الرئيسية
                    </a>
                    <a href="<?php echo e(route('careers.index')); ?>" 
                       class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                        <i class="fa-solid fa-briefcase ml-2"></i>
                        تصفح الوظائف الأخرى
                    </a>
                </div>
                
            </div>
            
            <!-- Footer Note -->
            <p class="text-center text-gray-500 text-sm mt-8">
                <i class="fa-solid fa-shield-halved ml-1"></i>
                بياناتك محمية ولن يتم مشاركتها مع أي طرف ثالث
            </p>
            
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/public/thank-you.blade.php ENDPATH**/ ?>