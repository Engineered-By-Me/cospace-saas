<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // الحقول المسموح بتعبئتها برمجياً
    protected $fillable = [
        'user_id',
        'space_id',
        'started_at',
        'ended_at',
        'total_price',
        'status'
    ];

    // الحجز ينتمي لمستخدم محدد
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // الحجز ينتمي لمكتب محدد
    public function space()
    {
        return $this->belongsTo(Space::class);
    }
}
