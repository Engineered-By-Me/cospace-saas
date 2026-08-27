<x-app-layout>
    <!-- عنوان الهيدر العلوي المترجم تلقائياً الخاص بالحزمة -->
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="direction: inherit; font-family: sans-serif;">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- حاوية المحتوى مع اتجاه اللغة الديناميكي والتنسيق البصري -->
    <div style="direction: inherit; font-family: sans-serif; padding: 40px 0;">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- صندوق البيانات الرئيسي بتصميم زجاجي هادئ وفخم -->
            <div style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border-radius: 16px; border: 1px solid rgba(229, 231, 235, 0.7); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); padding: 35px; text-align: center;">
                
                <!-- أيقونة ترحيبية حركية -->
                <div style="font-size: 48px; margin-bottom: 15px;">👋</div>
                
                <!-- اسم المستخدم والترحيب المترجم -->
                <h3 style="font-size: 24px; font-weight: bold; color: #111827; margin-bottom: 10px;">
                    {{ __('Welcome Message') }}, {{ Auth::user()->name }}!
                </h3>
                
                <p style="color: #059669; font-weight: 600; font-size: 15px; margin-bottom: 30px; display: inline-flex; align-items: center; gap: 6px; background: #d1fae5; padding: 6px 16px; border-radius: 9999px;">
                    ✅ {{ __('Logged In Alert') }}
                </p>
                
                <hr style="border: 0; border-top: 1px dashed #e5e7eb; margin: 25px 0;">

                <!-- صندوق الإجراء السريع لنقل المستخدم لعمله الفعلي بضغطة زر -->
                <div style="max-width: 400px; margin: 0 auto; background: #ffffff; padding: 20px; border-radius: 12px; border: 1px solid #edf2f7;">
                    <h4 style="font-size: 14px; font-weight: bold; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">
                        {{ __('Quick Action') }}
                    </h4>
                    <a href="{{ route('spaces.index') }}" style="display: block; background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 15px; box-shadow: 0 4px 6px -1px rgba(37,99,235,0.2);">
                        {{ __('Go To Spaces') }}
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
