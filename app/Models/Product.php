<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'discount',
        'final_price',
        'main_image',
        'image_gallery',
        'stock',
        'category_id',
        'isActive'
    ];
}
