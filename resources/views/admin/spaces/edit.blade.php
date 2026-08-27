@extends('layouts.app')

@section('content')
<div style="direction: inherit; font-family: sans-serif; max-width: 1100px; margin: 0 auto; padding: 20px 0;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
        <h1 style="font-size: 26px; font-weight: bold; color: #111827;">{{ __('Admin Dashboard Title') }}</h1>
        <a href="{{ route('admin.spaces.create') }}" style="background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 15px;">
            {{ __('Add Space Button') }}
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; padding: 14px; border-radius: 8px; margin-bottom: 25px; font-weight: bold; border: 1px solid #a7f3d0;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: inherit;">
            <thead>
                <tr style="background-color: #f9fafb; border-bottom: 2px solid #e5e7eb; color: #374151;">
                    <th style="padding: 16px;">{{ __('Space Name') }}</th>
                    <th style="padding: 16px;">{{ __('Space Type') }}</th>
                    <th style="padding: 16px;">{{ __('Capacity') }}</th>
                    <th style="padding: 16px;">{{ __('Price') }}</th>
                    <th style="padding: 16px; text-align: center;">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($spaces as $space)
                    <tr style="border-bottom: 1px solid #edf2f7; color: #4b5563;">
                        <td style="padding: 16px; font-weight: bold; color: #111827;">{{ $space->name }}</td>
                        <td style="padding: 16px;">{{ __($space->type) }}</td>
                        <td style="padding: 16px;">{{ $space->capacity }} {{ __('people') }}</td>
                        <td style="padding: 16px; font-weight: bold; color: #059669;">{{ $space->price_per_hour }} EUR</td>
                        <td style="padding: 16px; display: flex; justify-content: center; gap: 12px; align-items: center;">
                            <!-- زر التعديل -->
                            <a href="{{ route('admin.spaces.edit', $space->id) }}" style="background: #fff; color: #2563eb; border: 1px solid #bfdbfe; padding: 6px 14px; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: bold;">
                                {{ __('Edit') }}
                            </a>
                            <!-- نموذج الحذف السريع والآمن بـ JavaScript تأكيدي محترف -->
                            <form action="{{ route('admin.spaces.destroy', $space->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this space permanently?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer;">
                                    {{ __('Delete') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
