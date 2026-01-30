<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products_Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'item_id',
        'category_id',
    ];
}
