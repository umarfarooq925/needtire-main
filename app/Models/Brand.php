<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'meta_tags', 'meta_description'
    ];


    public function products(){
        return $this->hasMany(Product::class, 'brand_id', 'id');
    }


    /**
     * Get the BrandImage associated with the Brand
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function BrandImage()
    {
        return $this->hasOne(BrandImage::class,'brand_id','id');
    }



}
