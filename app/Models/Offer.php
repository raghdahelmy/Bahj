<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'discount', 
        'start_date',
        'end_date',
        'offerable_id',
        'offerable_type',
        'image',
    ];


    protected $casts = [
    'start_date' => 'datetime',
    'end_date'   => 'datetime',
];

    // Polymorphic relationship
    public function offerable()
    {
        return $this->morphTo();
    }

    public function wishlists()
{
    return $this->morphMany(Wishlist::class, 'wishable');
}

}
