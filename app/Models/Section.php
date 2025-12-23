<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'course_id', 
    ];

    // العلاقة مع الدروس
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // العلاقة مع الكورس
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
