<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://bunny.net">
        <link href="https://bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        
        <!-- حاوية الخلفية الكاملة المدعومة بصورة الهيرو والطبقة المظلمة -->
        <div style="position: relative; background-image: url('{{ asset('images/hero_bg.jpg') }}'); background-size: cover; background-position: center; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 20px;">
            
            <!-- طبقة تعتيم مظلمة خلف الصندوق لضمان تباين فخم -->
            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 1;"></div>

            <!-- محتوى النموذج الفعلي المرفوع فوق طبقة التعتيم -->
            <div style="position: relative; z-index: 2; width: 100%; display: flex; flex-direction: column; align-items: center;">
                
                <!-- شعار لارافيل الافتراضي مع إضاءة خفيفة -->
                <div style="margin-bottom: 20px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));">
                    <a href="/">
                        <x-application-logo class="w-20 h-20 fill-current text-white" />
                    </a>
                </div>

                <!-- الصندوق الزجاجي الشفاف الفخم الحاضن لبيانات الدخول أو التسجيل -->
                <div style="width: 100%; max-width: 450px; background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(12px); border-radius: 16px; border: 1px solid rgba(229, 231, 235, 0.6); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35); padding: 35px;">
                    {{ $slot }}
                </div>
                
            </div>
        </div>
        
    </body>
</html>
