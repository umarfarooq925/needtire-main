<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'meta_tags', 'meta_description'];


    public function products(){
        return $this->hasMany(Product::class, 'brand_id', 'id');
    }

    //MorphOne RelationShip With Imageable
    public function image(){
        return $this->morphOne(Image::class, 'Imageable');
    }
}
