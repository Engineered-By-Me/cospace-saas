@extends('layouts.app')

@section('content')
<div style="direction: inherit; font-family: sans-serif; max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
    
    <!-- عنوان الصفحة المترجم -->
    <h2 style="font-size: 22px; font-weight: bold; color: #111827; margin-bottom: 20px; text-align: center;">
        {{ __('Add New Space Title') }}
    </h2>
    <hr style="border: 0; border-top: 1px solid #e5e7eb; margin-bottom: 25px;">

    <form action="{{ route('admin.spaces.store') }}" method="POST">
        @csrf

        <!-- حقل الاسم المترجم -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #374151;">
                {{ __('Space Name Label') }}
            </label>
            <input type="text" name="name" required placeholder="{{ __('Space Name Placeholder') }}" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; direction: inherit;">
        </div>

        <!-- حقل النوع المترجم -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #374151;">
                {{ __('Space Type Label') }}
            </label>
            <select name="type" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; background: #fff; direction: inherit;">
                <option value="meeting_room">{{ __('meeting_room') }}</option>
                <option value="private_desk">{{ __('private_desk') }}</option>
                <option value="hot_desk">{{ __('hot_desk') }}</option>
            </select>
        </div>

        <!-- حقول السعر والسعة المترجمة -->
        <div style="margin-bottom: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #374151;">
                    {{ __('Price Per Hour Label') }}
                </label>
                <input type="number" step="0.01" name="price_per_hour" required placeholder="15.00" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; direction: inherit;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #374151;">
                    {{ __('Capacity Label') }}
                </label>
                <input type="number" name="capacity" required placeholder="5" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; direction: inherit;">
            </div>
        </div>

        <!-- زر الحفظ المترجم مع حركات الـ Hover التلقائية -->
        <button type="submit" style="width: 100%; background: #2563eb; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer;">
            {{ __('Save Space Button') }}
        </button>
    </form>

    <!-- زر العودة المطور والمترجم بالكامل -->
    <div style="margin-top: 20px; text-align: center;">
        <a href="{{ route('spaces.index') }}" 
           style="display: inline-flex; align-items: center; justify-content: center; width: 100%; background: #f3f4f6; color: #4b5563; padding: 14px; text-decoration: none; border-radius: 8px; font-size: 15px; font-weight: bold; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: all 0.25s ease-in-out;"
           onmouseover="this.style.background='#e5e7eb'; this.style.color='#111827'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 15px -3px rgba(0,0,0,0.05)';" 
           onmouseout="this.style.background='#f3f4f6'; this.style.color='#4b5563'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.05)';"
        >
            <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px; margin-left: 8px; margin-right: 8px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
            {{ __('Back to Public Spaces') }}
        </a>
    </div>
</div>
@endsection
