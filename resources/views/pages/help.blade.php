@php
    $isDashboard = auth()->check();
    $dashboardLayout = $isDashboard ? 'layouts.dashboard' : 'layouts.public';
    $locale = app()->getLocale();
    $wrapperClass = $isDashboard
        ? 'space-y-6'
        : 'mx-auto max-w-6xl space-y-6 px-4 pb-16 pt-28 sm:px-6 lg:px-8';
@endphp
@extends($dashboardLayout)

@section('title', __('pages.help.title'))
@section('page_title', __('pages.help.title'))

@section('content')
<div class="{{ $wrapperClass }}">
    <div id="corewise-chat-support" style="height: 75vh;"></div>
</div>

<script src="{{ asset('js/corewise-chat-widget.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.CorewiseChat) {
            return;
        }

        window.CorewiseChat.init({
            container: '#corewise-chat-support',
            endpoint: @json(url('/api/corewise-chat')),
            title: @json($locale === 'ar' ? 'دعم Core Wise' : 'Core Wise Support'),
            subtitle: @json($locale === 'ar' ? 'اسأل CoreBot مباشرة من هنا' : 'Ask CoreBot directly from here'),
            placeholder: @json($locale === 'ar' ? 'اكتب سؤالك عن Core Wise...' : 'Type your question about Core Wise...'),
            sendLabel: @json($locale === 'ar' ? 'إرسال' : 'Send'),
            welcomeMessage: @json($locale === 'ar' ? 'مرحباً، أنا CoreBot من Core Wise. كيف أقدر أساعدك؟' : 'Hello, I am CoreBot from Core Wise. How can I help you?'),
            errorMessage: @json($locale === 'ar' ? 'حصلت مشكلة مؤقتة. جرّب مرة ثانية.' : 'Something went wrong. Please try again.')
        });
    });
</script>
@endsection
