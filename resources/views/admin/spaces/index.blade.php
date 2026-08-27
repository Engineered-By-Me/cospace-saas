@extends('layouts.app')

@section('content')
<!-- حاوية الهيرو الإدارية المدعومة بالخلفية البصرية والاتجاه الديناميكي المعزز -->
<div style="position: relative; background-image: url('{{ asset('images/hero_bg.jpg') }}'); background-size: cover; background-position: center; padding: 60px 20px; border-radius: 16px; overflow: hidden; margin-top: 20px; direction: inherit; font-family: sans-serif; min-height: 70vh;">
    
    <!-- طبقة تعتيم زجاجية مظلمة لتعطي تباين حاد مع الصندوق الأبيض المرفوع -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.45); z-index: 1;"></div>

    <!-- محتوى الصفحة الفعلي المرفوع فوق طبقة التعتيم -->
    <div style="position: relative; z-index: 2; max-width: 1000px; margin: 0 auto;">
        
        <!-- الهيدر الداخلي للوحة مع أزرار الإضافة والتنقل -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
            <h1 style="font-size: 28px; font-weight: 800; color: #ffffff; text-shadow: 0 2px 4px rgba(0,0,0,0.4);">
                {{ __('Admin Dashboard Title') }}
            </h1>
            <a href="{{ route('admin.spaces.create') }}" style="background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 15px; box-shadow: 0 4px 12px rgba(37,99,235,0.3);">
                {{ __('Add Space Button') }}
            </a>
        </div>

        <!-- رسائل النجاح الخضراء المنبثقة -->
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 14px; border-radius: 8px; margin-bottom: 25px; font-weight: bold; border: 1px solid #a7f3d0; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        <!-- جدول الإدارة الفاخر بتصميم زجاجي شبه شفاف عازل للنصوص -->
        <div style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); border-radius: 16px; border: 1px solid rgba(229, 231, 235, 0.7); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: inherit;">
                <thead>
                    <tr style="background-color: #f9fafb; border-bottom: 2px solid #e5e7eb; color: #374151;">
                        <th style="padding: 18px;">{{ __('Space Name') }}</th>
                        <th style="padding: 18px;">{{ __('Space Type') }}</th>
                        <th style="padding: 18px;">{{ __('Capacity') }}</th>
                        <th style="padding: 18px;">{{ __('Price') }}</th>
                        <th style="padding: 18px; text-align: center;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($spaces as $space)
                        <tr style="border-bottom: 1px solid #edf2f7; color: #4b5563; transition: background 0.2s;">
                            <td style="padding: 18px; font-weight: bold; color: #111827;">{{ $space->name }}</td>
                            <td style="padding: 18px;">{{ __($space->type) }}</td>
                            <td style="padding: 18px;">{{ $space->capacity }} {{ __('people') }}</td>
                            <td style="padding: 18px; font-weight: bold; color: #059669;">{{ $space->price_per_hour }} EUR</td>
                            <td style="padding: 18px; display: flex; justify-content: center; gap: 12px; align-items: center;">
                                <!-- زر التعديل التفاعلي المحدث -->
                                <a href="{{ route('admin.spaces.edit', $space->id) }}" style="background: #ffffff; color: #2563eb; border: 1px solid #bfdbfe; padding: 7px 16px; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: bold; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                    {{ __('Edit') }}
                                </a>
                                <!-- زر الحذف الآمن -->
                                <form action="{{ route('admin.spaces.destroy', $space->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this space permanently?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 7px 16px; border-radius: 6px; font-size: 13px; font-weight: bold; cursor: pointer;">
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
</div>
@endsection
