<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. المسار الافتراضي للموقع
Route::get('/', function () {
    return view('welcome');
});

// 2. مسار تصفح المكاتب والمساحات المفتوح للجميع (الذي صممناه بالـ CSS والهيدر)
Route::get('/spaces', [SpaceController::class, 'index'])->name('spaces.index');

// 3. جدار حماية الحجوزات: لا يمكن الحجز إلا لمن سجل دخوله حصراً (الميزة الاحترافية الجديدة)
Route::middleware('auth')->group(function () {
    Route::get('/booking/create/{space_id}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');

    // المسار  لعرض حجوزات العميل الحالي 🌟
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my_bookings');
 // مسار توليد وتحميل الفاتورة بصيغة PDF 📄🌟
 Route::get('/booking/invoice/{booking_id}', [BookingController::class, 'downloadInvoice'])->name('booking.invoice');

});




// 4. المسارات التلقائية التي أضافتها حزمة Breeze للوحة التحكم الشخصية (اتركها كما هي)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




use App\Http\Middleware\IsAdmin;

// قفل مسارات الإدارة خلف جدار حماية تسجيل الدخول (auth) وجدار حماية المدير (IsAdmin)

// قفل مسارات الإدارة الكاملة (CRUD) خلف جدار حماية المدير
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. مسار عرض جدول إدارة المكاتب (اللوحة الرئيسية للمدير)
    Route::get('/spaces', [SpaceController::class, 'adminIndex'])->name('spaces.index');
    
    // 2. مسارات الإضافة
    Route::get('/spaces/create', [SpaceController::class, 'create'])->name('spaces.create');
    Route::post('/spaces/store', [SpaceController::class, 'store'])->name('spaces.store');
    
    // 3. مسارات التعديل والتحديث
    Route::get('/spaces/{id}/edit', [SpaceController::class, 'edit'])->name('spaces.edit');
    Route::put('/spaces/{id}/update', [SpaceController::class, 'update'])->name('spaces.update');
    
    // 4. مسار الحذف النهائي
    Route::delete('/spaces/{id}', [SpaceController::class, 'destroy'])->name('spaces.destroy');
});


// مسار تبديل لغة الموقع تلقائياً
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]); // حفظ الاختيار في جلسة المستخدم
    }
    return redirect()->back(); // العودة لنفس الصفحة
})->name('lang.switch');

// استدعاء ملف مسارات تسجيل الدخول والخروج الافتراضي (مهم جداً)
require __DIR__.'/auth.php';
