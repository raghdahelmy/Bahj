<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
       protected $fillable = ['image', 'name'];
    public function products()
    {
        return $this->hasMany(Product::class);
    }

     public function course()
    {
        return $this->hasMany(Course::class);
    }
}
