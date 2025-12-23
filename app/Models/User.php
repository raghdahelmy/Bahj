<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'phone',
    'role',
    'id_number',
    'id_image',
    'license_file',
    'additional_file',
    'approval_status',
    'fcm_token',
    'avatar',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTrainer(): bool
    {
        return $this->role === 'trainer';
    }

  

    public function isUser(): bool
    {
        return $this->role === 'user';
    }







  public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function cartItems()
    {
        return $this->hasManyThrough(CartItem::class, Cart::class);
        //hasManyThrough
        // دي علاقة غير مباشرة بتخلي المستخدم يقدر يجيب كل الـ
        //CartItems بتاعته من خلال الـ Cart.
    }
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'subscriptions')
                    ->withPivot('status')
                    ->withTimestamps();
    }






public function orders()
{
    return $this->hasMany(Order::class);
}




 public function products()
    {
        return $this->hasMany(Product::class);
    }


    public function notifications()
{
    return $this->hasMany(Notification::class);
}

}
