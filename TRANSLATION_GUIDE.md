# دليل نظام الترجمة - HR Genie

## نظرة عامة
تم تطبيق نظام ترجمة متعدد اللغات باستخدام Laravel مع دعم 3 لغات:
- العربية (ar) - اللغة الافتراضية
- الإنجليزية (en)
- الفرنسية (fr)

## الملفات المهمة

### 1. ملفات الترجمة
```
lang/
├── ar/
│   ├── home.php      # ترجمات الصفحة الرئيسية
│   └── navbar.php    # ترجمات شريط التنقل
├── en/
│   ├── home.php
│   └── navbar.php
└── fr/
    ├── home.php
    └── navbar.php
```

### 2. Middleware
- `app/Http/Middleware/SetLocale.php` - يتحكم في تبديل اللغة

### 3. Controller
- `app/Http/Controllers/LocaleController.php` - يدير تبديل اللغة

### 4. Routes
```php
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');
```

## كيفية الاستخدام

### في Blade Templates
```php
{{-- استخدام الترجمة --}}
{{ __('home.hero.headline') }}

{{-- التحقق من اللغة الحالية --}}
@if(app()->getLocale() == 'ar')
    {{-- محتوى عربي --}}
@endif

{{-- تغيير الاتجاه حسب اللغة --}}
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
```

### تبديل اللغة
```php
<a href="{{ route('locale.switch', 'ar') }}">العربية</a>
<a href="{{ route('locale.switch', 'en') }}">English</a>
<a href="{{ route('locale.switch', 'fr') }}">Français</a>
```

## إضافة ترجمات جديدة

### 1. إضافة مفاتيح جديدة
في `lang/ar/home.php`:
```php
return [
    'new_section' => [
        'title' => 'عنوان جديد',
        'description' => 'وصف جديد',
    ],
];
```

### 2. استخدامها في Blade
```php
{{ __('home.new_section.title') }}
{{ __('home.new_section.description') }}
```

## الإعدادات

### config/app.php
```php
'locale' => env('APP_LOCALE', 'ar'),  // اللغة الافتراضية
'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),  // اللغة الاحتياطية
'available_locales' => ['ar', 'en', 'fr'],  // اللغات المتاحة
```

## الصفحات المترجمة حالياً
✅ الصفحة الرئيسية (welcome.blade.php)
✅ شريط التنقل (navbar.blade.php)

## الصفحات التي تحتاج ترجمة
- صفحة التسجيل (register.blade.php)
- صفحة تسجيل الدخول (login.blade.php)
- لوحة التحكم (dashboard.blade.php)
- باقي الصفحات

## ملاحظات مهمة
1. اللغة الافتراضية هي العربية (ar)
2. يتم حفظ اللغة المختارة في Session
3. الاتجاه (RTL/LTR) يتغير تلقائياً حسب اللغة
4. العربية والفرنسية تستخدم RTL، الإنجليزية تستخدم LTR
