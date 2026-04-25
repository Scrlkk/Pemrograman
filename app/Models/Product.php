<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'category_id',
        'harga',
        'stok',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
