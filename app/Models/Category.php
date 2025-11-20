<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'image'
    ];

    /**
     * Get all of the categoryWidth for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function categoryWidth()
    {
        return $this->hasMany(CategoryWidth::class, 'category_id', 'id');
    }

    /**
     * Get all of the categoryRatio for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function categoryRatio()
    {
        return $this->hasMany(categoryRatio::class, 'category_id', 'id');
    }


    /**
     * Get all of the caategoryRims for the Category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function caategoryRims()
    {
        return $this->hasMany(CategoryRim::class, 'category_id', 'id');
    }


}
