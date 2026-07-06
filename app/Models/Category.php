<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'image',
        'is_active'
    ];
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}
