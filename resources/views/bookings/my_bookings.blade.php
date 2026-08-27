@extends('layouts.app')

@section('content')
<div style="direction: inherit; font-family: sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px 0;">
    <!-- عنوان الصفحة المترجم -->
    <h1 style="font-size: 26px; font-weight: bold; color: #111827; margin-bottom: 25px;">
        {{ __('My Bookings Title') }}
    </h1>

    @if($bookings->isEmpty())
        <div style="background: #ffffff; padding: 40px; border-radius: 12px; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 18px; margin-bottom: 20px;">{{ __('No Bookings Found') }}</p>
            <a href="{{ route('spaces.index') }}" style="background: #2563eb; color: #ffffff; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold;">
                {{ __('Browse Spaces Now') }}
            </a>
        </div>
    @else
        <div style="background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: inherit;">
                <thead>
                    <tr style="background-color: #f9fafb; border-bottom: 2px solid #e5e7eb; color: #374151;">
                        <th style="padding: 16px;">{{ __('Space Name') }}</th>
                        <th style="padding: 16px;">{{ __('Start Time') }}</th>
                        <th style="padding: 16px;">{{ __('End Time') }}</th>
                        <th style="padding: 16px;">{{ __('Total Cost') }}</th>
                        <th style="padding: 16px;">{{ __('Booking Status') }}</th>
                        <th style="padding: 16px; text-align: center; width: 100px;">{{ __('Invoice') }}</th>


                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr style="border-bottom: 1px solid #edf2f7; color: #4b5563;">
                            <td style="padding: 16px; font-weight: bold; color: #111827;">{{ $booking->space->name }}</td>
                            <td style="padding: 16px; direction: ltr;">{{ $booking->started_at }}</td>
                            <td style="padding: 16px; direction: ltr;">{{ $booking->ended_at }}</td>
                            <td style="padding: 16px; font-weight: bold; color: #059669;">{{ $booking->total_price }} EUR</td>
                            <td style="padding: 16px;">
                                <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 9999px; font-size: 13px; font-weight: bold;">
                                    {{ __($booking->status) }}
                                </span>
                            </td>
                         
                            <td style="padding: 16px; text-align: center; vertical-align: middle;">
    <!-- أيقونة سهم تحميل عصرية وتفاعلية مع تأثير حركي ناعم -->
    <a href="{{ route('booking.invoice', $booking->id) }}" 
       title="{{ __('Download Invoice') }}" 
       style="display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; background-color: #eff6ff; color: #2563eb; border-radius: 50%; border: 1px solid #bfdbfe; transition: all 0.2s ease-in-out; text-decoration: none;"
       onmouseover="this.style.backgroundColor='#2563eb'; this.style.color='#ffffff'; this.style.transform='scale(1.1)';" 
       onmouseout="this.style.backgroundColor='#eff6ff'; this.style.color='#2563eb'; this.style.transform='scale(1)';"
    >
        <!-- رسمة سهم التحميل الهندسي النقي (SVG) -->
        <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 20px; height: 20px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
        </svg>
    </a>
</td>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
