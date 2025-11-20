<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id', 'catalog',
        'name', 'slug', 'price',
        'atlanta_qty',
        'charlotte_qty',
        'louisana_qty',
        'sanantonio_qty',
        'houston_qty',
        'dallas_qty',
        'total_qty',
        'description', 'long_description', 'meta_tags', 'meta_description', 'is_published',
    ];


    public function getWarehouseProduct($id)
    {
        return Product::select('id','name','price','atlanta_qty','charlotte_qty','louisana_qty','sanantonio_qty','houston_qty',
        'dallas_qty','total_qty')
        ->groupby('id','name','price','atlanta_qty','charlotte_qty','louisana_qty','sanantonio_qty','houston_qty',
        'dallas_qty','total_qty')
        ->where('id',$id)
        ->first();

    }

    public function getProductById($id)
    {
        return Product::where('id',$id)->first();
    }

    //Belongs To RelationShip With Brands
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    //MorphMany RelationShip With Imageable
    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
    public function getSpecificationByProductId($product_id)
    {
        // dd("hello");
       return Specificatio::where('product_id',$product_id)->first();
    }

    // Comments Review

    /**
     * Get the comments for the Product.
     */
    public function comments()
    {
        return $this->hasMany(Review::class);
    }


    public function specificaition()
    {
        return $this->hasOne(Specificatio::class, 'product_id');
    }

    /**
     * Get all of the coupans for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coupans()
    {
        return $this->hasMany(CoupanCategories::class, 'product_id', 'id');
    }
}
