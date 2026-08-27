@extends('layouts.app')

@section('content')
<!-- حقن كود الحركة التفاعلية للبطاقات عبر الـ Hover -->
<style>
    .space-card {
        background: #ffffff; 
        border-radius: 16px; 
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
        border: 1px solid #e5e7eb; 
        overflow: hidden; 
        display: flex; 
        flex-direction: column;
        transition: all 0.3s ease-in-out; /* حركة انسيابية ناعمة مدتها 0.3 ثانية */
    }
    /* تأثير الحركة السحري عند تمرير مؤشر الفأرة 🚀 */
    .space-card:hover {
        transform: translateY(-8px); /* رفع البطاقة للأعلى بمقدار 8 بكسل */
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); /* ظل أعمق وأفخم */
        border-color: #3b82f6; /* تغيير خفيف للحدود نحو اللون الأزرق */
    }
    /* تأثير تكبير الصورة الخفيف بداخل البطاقة */
    .image-container {
        overflow: hidden;
        position: relative;
    }
    .space-card img {
        transition: transform 0.5s ease;
    }
    .space-card:hover img {
        transform: scale(1.06); /* تكبير الصورة بنسبة 6% داخل إطارها */
    }
</style>

<div style="direction: inherit; font-family: sans-serif; padding: 20px 0;">
    
    <h1 style="font-size: 32px; font-weight: 800; color: #111827; text-align: center; margin-bottom: 35px; letter-spacing: -0.5px;">
        {{ __('Spaces Title') }}
    </h1>
    
    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; padding: 15px; border-radius: 12px; margin-bottom: 30px; text-align: center; font-weight: bold; border: 1px solid #a7f3d0; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            {{ session('success') }}
        </div>
    @endif

    <!-- شبكة عرض المكاتب بتنسيق مرن وسريع -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px;">
        @foreach($spaces as $space)
            <!-- كلاس الكرت التفاعلي الجديد -->
            <div class="space-card">
                
                <!-- حاوية الصورة مع تأثير التكبير -->
                <div class="image-container">
                    <img src="{{ asset('images/' . $space->type . '.jpg') }}" alt="{{ $space->name }}" style="width: 100%; height: 210px; object-fit: cover;">
                </div>

                <div style="padding: 24px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; background: #ffffff;">
                    <div>
                        <h3 style="font-size: 22px; font-weight: bold; color: #111827; margin-top: 0; margin-bottom: 12px;">{{ $space->name }}</h3>
                        
                        <span style="background: #eff6ff; color: #2563eb; padding: 6px 14px; border-radius: 9999px; font-size: 13px; font-weight: bold; display: inline-block; margin-bottom: 15px;">
                            {{ __('Space Type') }}: {{ __($space->type) }}
                        </span>
                        
                        <p style="color: #4b5563; font-size: 15px; margin-top: 5px; margin-bottom: 5px; display: flex; align-items: center; gap: 6px;">
                            👥 {{ __('Capacity') }}: <strong>{{ $space->capacity }}</strong> {{ __('people') }}
                        </p>
                    </div>
                    <div>
                        <div style="font-size: 19px; font-weight: 800; color: #059669; margin: 20px 0; border-top: 1px dashed #e5e7eb; padding-top: 15px;">
                            💰 {{ __('Price') }}: {{ $space->price_per_hour }} EUR / <span style="font-size: 14px; font-weight: normal; color: #6b7280;">{{ __('per hour') }}</span>
                        </div>
                        
                        <a href="{{ route('booking.create', $space->id) }}" style="display: block; text-align: center; background: #2563eb; color: #ffffff; padding: 14px; text-decoration: none; border-radius: 10px; font-weight: bold; font-size: 15px; box-shadow: 0 4px 6px -1px rgba(37,99,235,0.2); transition: background 0.2s;">
                            {{ __('Book Now') }} 🏢
                        </a>
                    </div>
                </div>

            </div>
        @endforeach
    </div>
</div>
@endsection
