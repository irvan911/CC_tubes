<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'category', 'description', 'price', 'emoji', 'is_available'];

    protected $casts = ['is_available' => 'boolean'];
}
