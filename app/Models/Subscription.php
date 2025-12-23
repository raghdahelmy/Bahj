<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'lesson_id', 'status','payment_status',
        'payment_gateway',
        'payment_reference',
    ];

    // 🔹 الاشتراك تابع لمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 الاشتراك تابع لدرس
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
    public function payment()
{
    return $this->hasOne(Payment::class);
}

}
