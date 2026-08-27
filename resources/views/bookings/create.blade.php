@extends('layouts.app')

@section('content')
<div style="direction: inherit; font-family: sans-serif; max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
    
    <!-- عناوين الاستمارة المترجمة تلقائياً -->
    <h2 style="font-size: 22px; font-weight: bold; color: #111827; margin-bottom: 10px;">
        {{ __('Confirm Booking For') }}: {{ $space->name }}
    </h2>
    <p style="color: #4b5563; margin-bottom: 8px;">
        💰 {{ __('Price Per Hour') }}: <strong style="color: #059669;">{{ $space->price_per_hour }} EUR</strong>
    </p>
    <p style="color: #4b5563; margin-bottom: 15px;">
        👥 {{ __('Capacity') }}: {{ $space->capacity }} {{ __('people') }}
    </p>
    <hr style="border: 0; border-top: 1px solid #e5e7eb; margin-bottom: 25px;">

    <!-- عرض رسائل الخطأ في حال تضارب المواعيد -->
    @if(session('error'))
        <div style="background-color: #fef2f2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1px solid #fca5a5;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf
        <input type="hidden" name="space_id" value="{{ $space->id }}">

        <!-- حقل تاريخ البداية المترجم -->
        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #374151;">
                {{ __('Booking Start Date & Time') }}:
            </label>
            <input type="datetime-local" name="started_at" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; background: #fff; color: #1f2937;">
        </div>

        <!-- حقل تاريخ النهاية المترجم -->
        <div style="margin-bottom: 28px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #374151;">
                {{ __('Booking End Date & Time') }}:
            </label>
            <input type="datetime-local" name="ended_at" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; background: #fff; color: #1f2937;">
        </div>

        <!-- زر التأكيد المترجم -->
        <button type="submit" style="width: 100%; background: #059669; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.2s;">
            {{ __('Confirm Instant Booking') }} 🚀
        </button>
    </form>
</div>
@endsection
