<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeValue extends Model
{
    //
    protected $fillable = ['attribute_id', 'value'];


    protected $casts = [
    'value' => 'array',
    ];


    // Relationship with VariantAttribute
    public function variantAttribute()
    {
        return $this->belongsTo(VariantAttribute::class, 'attribute_id');
    }
}
