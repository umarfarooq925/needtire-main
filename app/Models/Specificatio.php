<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specificatio extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'width',
        'ratio',
        'rim'
    ];

    public function getSpecificationByProductId($product_id)
    {
       return Specificatio::where('product_id',$product_id)->first();
    }

    /**
     * Get the product that owns the Specificatio
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class,);
    }

    // public function getProductImage($id)
    // {
    //     return Image::where('imageable_id',$id)->first();
    // }
}
