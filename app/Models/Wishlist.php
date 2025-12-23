<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wishable_id',
        'wishable_type',
    ];

    // 🔗 العلاقة بالمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 العلاقة polymorphic لأي عنصر
    public function wishable()
    {
        return $this->morphTo();
    }
}
