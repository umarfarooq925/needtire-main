<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'prod_qty',
        'price'
    ];



    public function getCartById($id)
    {
        return Cart::where('id',$id)->first();
    }
    // relation belogns to Product

    public function products(){
        return $this->belongsTo(Product::class,'product_id','id');
    }

    public function brand(){
        return $this->belongsTo(Product::class,'brand_id','id');
    }
}


