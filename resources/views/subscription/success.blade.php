@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="max-w-lg w-full space-y-8 bg-white p-10 rounded-[2.5rem] shadow-xl border border-slate-100 text-center relative overflow-hidden">
        
        <!-- Decorative Background -->
        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-green-50 to-white -z-10"></div>
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-green-100 rounded-full blur-3xl opacity-50 -z-10"></div>

        <!-- Success Icon -->
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-8 border-4 border-white shadow-lg">
            <i class="fa-solid fa-check text-4xl text-green-500"></i>
        </div>
        
        <h2 class="mt-6 text-3xl font-black text-slate-900">
            {{ app()->getLocale() == 'ar' ? 'تمت العملية بنجاح!' : 'Payment Successful!' }}
        </h2>
        
        <p class="mt-2 text-lg text-slate-600 font-medium">
            {{ app()->getLocale() == 'ar' ? 'شكراً لثقتك بنا. تم تفعيل اشتراكك بنجاح، ومؤسستك الآن تستمتع بكل مميزات الخطة الجديدة.' : 'Thank you for your trust. Your subscription has been activated successfully, and your company now enjoys all the features of the new plan.' }}
        </p>

        <div class="mt-8 bg-slate-50 rounded-2xl p-6 border border-slate-100">
            <h3 class="text-slate-800 font-bold mb-2">
                {{ app()->getLocale() == 'ar' ? 'ماذا بعد؟' : 'What\'s next?' }}
            </h3>
            <p class="text-slate-500 text-sm">
                {{ app()->getLocale() == 'ar' ? 'يمكنك الآن البدء في إضافة موظفيك وإدارة شركتك بكل سهولة من خلال لوحة التحكم الخاصة بك.' : 'You can now start adding your employees and managing your company easily from your dashboard.' }}
            </p>
        </div>

        <div class="mt-10 flex flex-col gap-4">
            <a href="{{ route('dashboard') }}" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-2xl shadow-sm text-lg font-bold text-white bg-[#00838f] hover:bg-[#006064] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#00838f] transition-all hover:-translate-y-1">
                {{ app()->getLocale() == 'ar' ? 'الانتقال إلى لوحة التحكم' : 'Go to Dashboard' }}
                <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} mx-2 mt-1.5"></i>
            </a>
            
            <a href="{{ route('home') }}" class="w-full flex justify-center py-4 px-4 border-2 border-slate-200 rounded-2xl text-lg font-bold text-slate-600 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200 transition-all">
                {{ app()->getLocale() == 'ar' ? 'العودة للصفحة الرئيسية' : 'Return to Home' }}
            </a>
        </div>
    </div>
</div>
@endsection
