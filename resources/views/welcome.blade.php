@extends('layouts.app')

@section('content')
<!-- حاوية الهيرو الرئيسية المدعومة بالخلفية البصرية والاتجاه الديناميكي المعزز -->
<div style="position: relative; background-image: url('{{ asset('images/hero_bg.jpg') }}'); background-size: cover; background-position: center; padding: 140px 20px; border-radius: 16px; overflow: hidden; margin-top: 20px; direction: inherit; font-family: sans-serif;">
    
    <!-- طبقة تعتيم زجاجية احترافية متوازنة لضمان حدة وضوح النصوص بتباين عالٍ -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.5) 100%); z-index: 1;"></div>

    <div style="position: relative; z-index: 2; text-align: center; color: #ffffff; padding: 0 10px;">
        <!-- عنوان الهيرو المترجم تلقائياً -->
        <h1 style="font-size: 44px; font-weight: 800; margin-bottom: 24px; text-shadow: 0 4px 12px rgba(0,0,0,0.5); letter-spacing: -0.5px; line-height: 1.3;">
            {{ __('Hero Title') }}
        </h1>
        
        <!-- الفقرة الوصفية المترجمة تلقائياً -->
        <p style="font-size: 19px; color: #f3f4f6; max-width: 700px; margin: 0 auto 48px auto; line-height: 1.8; text-shadow: 0 2px 6px rgba(0,0,0,0.4); font-weight: 400;">
            {{ __('Hero Subtitle') }}
        </p>

        <!-- أزرار التنقل التدفقية الذكية والمترجمة -->
        <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; align-items: center;">
            <a href="{{ route('spaces.index') }}" style="background: #2563eb; color: white; padding: 16px 36px; text-decoration: none; border-radius: 10px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 14px rgba(37,99,235,0.4); transform: translateY(0); transition: all 0.2s ease-in-out;">
                {{ __('Browse Spaces Button') }}
            </a>
            
            @guest
                <a href="{{ route('login') }}" style="background: rgba(255,255,255,0.12); color: white; padding: 16px 36px; text-decoration: none; border-radius: 10px; font-weight: bold; font-size: 16px; border: 1px solid rgba(255,255,255,0.35); backdrop-filter: blur(8px); transition: all 0.2s ease-in-out;">
                    {{ __('Login Button') }}
                </a>
            @endguest
        </div>
    </div>
</div>
@endsection
