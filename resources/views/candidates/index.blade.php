<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidates - HR Genie</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">

    @include('components.navbar')

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 min-h-[70vh]">
            <div class="text-center py-16">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-[#00838f]/10 flex items-center justify-center">
                    <i class="fa-solid fa-users text-4xl text-[#00838f]"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Candidates</h3>
                <p class="text-gray-500">Candidates page UI coming soon</p>
            </div>
        </div>
    </div>

</body>
</html>
