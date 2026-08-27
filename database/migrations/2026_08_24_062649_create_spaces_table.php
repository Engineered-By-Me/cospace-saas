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
        Schema::create('spaces', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المكتب أو الغرفة (مثل: Meeting Room A)
            $table->string('type'); // النوع (مثل: meeting_room, private_desk, hot_desk)
            $table->decimal('price_per_hour', 8, 2); // السعر بالساعة (مثل: 15.50 يورو)
            $table->integer('capacity'); // القدرة الاستيعابية لعدد الأشخاص
            $table->boolean('is_available')->default(true); // هل المساحة متاحة حالياً أم تحت الصيانة
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spaces');
    }
};
