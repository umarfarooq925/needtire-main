<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoupanCategories extends Model
{
    use HasFactory ,SoftDeletes;

    protected $fillable = [
        'product_id',
        'coupan_name',
        'coupan_image',
        'coupan_discount_price',
        'status'
    ];


    /**
     * Get the product that owns the CoupanCategories
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
