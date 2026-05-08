<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كود التحقق - HR Genie</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            direction: rtl;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
            padding: 30px;
            text-align: center;
        }
        .header img {
            height: 50px;
            margin-bottom: 10px;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 40px 30px;
            text-align: center;
        }
        .content h2 {
            color: #006064;
            margin-bottom: 20px;
        }
        .content p {
            color: #666666;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .otp-box {
            background-color: #e0f2f1;
            border: 2px dashed #00838f;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
        }
        .otp-code {
            font-size: 48px;
            font-weight: bold;
            color: #00838f;
            letter-spacing: 10px;
            font-family: 'Courier New', monospace;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666666;
            font-size: 12px;
        }
        .footer a {
            color: #00838f;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>HR Genie</h1>
            <p style="color: #ffffff; margin: 0;">نظام إدارة الموارد البشرية</p>
        </div>
        
        <div class="content">
            <h2>كود التحقق الخاص بك</h2>
            
            <p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'registration'): ?>
                    مرحباً بك في HR Genie! استخدم الكود التالي لإتمام عملية التسجيل:
                <?php elseif($type === 'password_reset'): ?>
                    استخدم الكود التالي لإعادة تعيين كلمة المرور الخاصة بك:
                <?php else: ?>
                    استخدم الكود التالي لتسجيل الدخول:
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
            
            <div class="otp-box">
                <div class="otp-code"><?php echo e($otp); ?></div>
            </div>
            
            <p style="color: #999999; font-size: 14px;">
                هذا الكود صالح لمدة 10 دقائق فقط
            </p>
            
            <div class="warning">
                <strong>تحذير أمني:</strong><br>
                لا تشارك هذا الكود مع أي شخص. فريق HR Genie لن يطلب منك هذا الكود أبداً.
            </div>
            
            <p style="margin-top: 30px; color: #999999; font-size: 14px;">
                إذا لم تطلب هذا الكود، يرجى تجاهل هذه الرسالة.
            </p>
        </div>
        
        <div class="footer">
            <p>
                © <?php echo e(date('Y')); ?> HR Genie. جميع الحقوق محفوظة.<br>
                <a href="<?php echo e(route('terms')); ?>">الشروط والأحكام</a> | <a href="<?php echo e(route('privacy')); ?>">سياسة الخصوصية</a> | <a href="<?php echo e(route('company.show', ['page' => 'contact'])); ?>">اتصل بنا</a>
            </p>
        </div>
    </div>
</body>
</html>

<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/emails/otp.blade.php ENDPATH**/ ?>