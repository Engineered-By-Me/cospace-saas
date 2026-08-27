<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // التواجد فوق الكلاس حصراً
use Illuminate\Database\Eloquent\Model;

class Space extends Model
{
    use HasFactory; // تفعيل الترايت هنا بشكل نظيف

    protected $fillable = [
        'name',
        'type',
        'price_per_hour',
        'capacity',
        'is_available'
    ];

    // المكتب يمكن أن يُحجز لمرات متعددة
public function bookings()
{
    return $this->hasMany(Booking::class);
}

}




