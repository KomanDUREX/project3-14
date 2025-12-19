<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    // таблиця
    protected $table = 'categories';

    // дозволені поля
    protected $fillable = [
        'name',
        'description',
    ];

    // зв'язок: категорія має багато товарів
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
