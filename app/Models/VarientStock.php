<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarientStock extends Model
{
    //
    protected $fillable = [
        'product_id',
        'variant_attributes_id',
        'attribute_value_id',
        'stock',
    ];

    public function product()
    {
        return $this->belongsTo(ProductVarient::class);
    }
    public function variantAttribute()
    {
        return $this->belongsTo(VariantAttribute::class, 'variant_attributes_id');
    }
    public function attributeValue()
    {
        return $this->belongsTo(AttributeValue::class, 'attribute_value_id');
    }

}
