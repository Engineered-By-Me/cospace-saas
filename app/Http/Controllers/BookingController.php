<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Space;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class BookingController extends Controller
{
    /**
     * عرض صفحة نموذج الحجز لمكتب محدد
     */
    public function create($space_id)
    {
        // جلب بيانات المكتب أو رفع خطأ 404 إذا كان الرقم غير موجود
        $space = Space::findOrFail($space_id);
        
        // فتح الصفحة وتمرير بيانات المكتب لها
        return view('bookings.create', compact('space'));
    }

    /**
     * استقبال بيانات الحجز وفحص التضارب وحفظه في قاعدة البيانات
     */
    public function store(Request $request)
    {
        // 1. جدار الحماية والتحقق من صحة المدخلات والتاريخ المستقبلي
        $request->validate([
            'space_id' => 'required|exists:spaces,id',
            'started_at' => 'required|date|after:now',
            'ended_at' => 'required|date|after:started_at',
        ]);

        // جلب بيانات المكتب لحساب السعر لاحقاً
        $space = Space::findOrFail($request->space_id);

        // 2. تفعيل "الكماشة الزمنية" الذكية لمنع تضارب المواعيد في قاعدة البيانات
        $isBooked = Booking::where('space_id', $request->space_id)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($request) {
                $query->where('started_at', '<', $request->ended_at)
                      ->where('ended_at', '>', $request->started_at);
            })->exists();

        // إذا وجدنا حجزاً متقاطعاً، نرفض العملية فوراً ونعيد المستخدم للخلف
                // إذا وجدنا حجزاً متقاطعاً، نرفض العملية فوراً ونعيد المستخدم للخلف بالرسالة المترجمة
                if ($isBooked) {
                    return redirect()->back()->with('error', __('Space Already Booked Message'));
                }
        

        // 3. حساب عدد الساعات تلقائياً باستخدام مكتبة Carbon الذكية
        $start = Carbon::parse($request->started_at);
        $end = Carbon::parse($request->ended_at);
        $hours = $start->diffInHours($end);

        // حماية الحد الأدنى: إذا كان الحجز أقل من ساعة، نحسبه كساعة كاملة
        if ($hours == 0) { 
            $hours = 1; 
        }

        // حساب التكلفة الإجمالية
        $totalPrice = $hours * $space->price_per_hour;

        $userId = auth()->id(); 


        // 4. حفظ الحجز بنجاح في قاعدة البيانات ببيانات مؤكدة
        Booking::create([
        'user_id' => $userId,
          'space_id' => $space->id,
            'started_at' => $request->started_at,
            'ended_at' => $request->ended_at,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
        ]);
        // تقريب السعر الإجمالي والساعات لمرتبتين عشريتين فقط لمنع الأرقام العشوائية الطويلة
        $formattedPrice = number_format($totalPrice, 2);
        $formattedHours = number_format($hours, 2);

        // إرسال رسالة النجاح المترجمة ديناميكياً مع استبدال الأرقام المحجوزة
        return redirect()->route('spaces.index')->with('success', __('Booking Success Message', [
            'price' => $formattedPrice,
            'hours' => $formattedHours
        ]));
    }
/**
 * عرض قائمة الحجوزات الخاصة بالعميل الحالي المسجل
 */
public function myBookings()
{
    // جلب حجوزات المستخدم الحالي مع بيانات المكتب المرتبط بها لتسريع الاستعلام (Eager Loading)
    $bookings = Booking::where('user_id', auth()->id())
        ->with('space') // علاقة الـ belongsTo التي برمجناها في الموديل
        ->orderBy('started_at', 'desc') // عرض الحجوزات الأحدث أولاً
        ->get();

    // فتح صفحة العرض وتمرير الحجوزات لها
    return view('bookings.my_bookings', compact('bookings'));
}

/**
 * توليد الفاتورة الضريبية وتحميلها بصيغة PDF
 */
public function downloadInvoice($booking_id)
{
    // جلب بيانات الحجز مع العميل والمكتب المرتبط به، وتأكيد أن الحجز يخص المستخدم الحالي لحماية الخصوصية
    $booking = Booking::where('id', $booking_id)
        ->where('user_id', auth()->id())
        ->with(['space', 'user'])
        ->firstOrFail();

    // حساب الضريبة الأوروبية الافتراضية (مثلاً 19%)
    $taxRate = 0.19;
    $taxAmount = $booking->total_price * $taxRate;
    $subtotal = $booking->total_price - $taxAmount;

    // تمرير البيانات إلى قالب تصميم الفاتورة
    $pdf = Pdf::loadView('bookings.invoice_pdf', compact('booking', 'taxAmount', 'subtotal'));

    // إجبار المتصفح على تحميل الملف باسم مخصص يحتوي على رقم الحجز
    return $pdf->download('invoice-cospace-' . $booking->id . '.pdf');
}
}
