<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVarient extends Model
{
    //
    protected $fillable = [
        'name',
        'category_id',
        'unit',
        'product_type',
        'buy_price',
        'sell_price',
        'stock_quantity',
        'description',
        'image',
    ];

    protected $casts = [
        'variant_data' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
