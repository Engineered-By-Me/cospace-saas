<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // ربط الحجز بجدول المستخدمين (إذا حُذف المستخدم يُحذف حجزه تلقائياً)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // ربط الحجز بجدول المساحات والمكاتب (إذا حُذف المكتب يُحذف الحجز المرتبط به)
            $table->foreignId('space_id')->constrained()->cascadeOnDelete();
            
            // أوقات وتواريخ بداية ونهاية الحجز بالساعة والدقيقة
            $table->dateTime('started_at');
            $table->dateTime('ended_at');
            
            // التكلفة المالية الإجمالية للحجز
            $table->decimal('total_price', 8, 2);
            
            // حالة الحجز الحالية (pending: قيد الانتظار، confirmed: مؤكد، cancelled: ملغى)
            $table->string('status')->default('pending');
            
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
