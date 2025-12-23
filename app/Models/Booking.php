<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'meetup_id',
        'user_id',
        'beneficiary_name',
        'age',
        'national_id',
        'has_disease',
        'needs_companion',
        'phone',
        'address',
        'source',
        'notes',
        'status',
    ];

    protected $casts = [
        'has_disease' => 'boolean',
        'needs_companion' => 'boolean',
    ];

    public function meetup()
    {
        return $this->belongsTo(Meetup::class);
    }
    public function user()
{
    return $this->belongsTo(User::class);
}

}
