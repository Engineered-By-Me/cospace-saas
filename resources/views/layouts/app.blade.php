<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- تنسيقات حركية تفاعلية لجميع الأزرار والروابط في المنصة -->
        <style>
            /* 1. تأثير حركي ناعم لأزرار "احجز الآن" وإطلاق المساحات */
            a[style*="background: #2563eb"], 
            a[style*="background-color: #2563eb"],
            button[type="submit"] {
                transition: all 0.25s ease-in-out !important;
            }

            /* الحركة السحرية عند تمرير المؤشر فوق الأزرار الزرقاء والخضراء 🚀 */
            a[style*="background: #2563eb"]:hover, 
            a[style*="background-color: #2563eb"]:hover,
            button[type="submit"]:hover {
                transform: translateY(-3px) !important; /* ارتفاع خفيف للأعلى */
                box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3), 0 4px 6px -2px rgba(37, 99, 235, 0.05) !important; /* ظل أعمق */
                filter: brightness(1.1); /* إضاءة الزر بنسبة 10% إضافية لجمالية تفاعلية */
            }

            /* تأثير عند الضغط الفعلي على الزر (Click Effect) */
            a[style*="background: #2563eb"]:active,
            button[type="submit"]:active {
                transform: translateY(-1px) !important;
                box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2) !important;
            }
        </style>




    </head>
    <body class="font-sans antialiased" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <!-- الدمج الذكي: يعرض محتوى لارايفيل بريز أو محتوى صفحاتنا المخصصة -->
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </body>
</html>
