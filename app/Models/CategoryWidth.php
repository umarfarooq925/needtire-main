<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryWidth extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'category_width',
    ];


    /**
     * Get the category that owns the CategoryWidth
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }


    /**
     * Get all of the categoryRatio for the CategoryWidth
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function categoryRatio()
    {
        return $this->hasMany(CategoryRatio::class, 'category_width_id', 'id');
    }

    /**
     * Get all of the categoryRims for the CategoryWidth
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function categoryRims()
    {
        return $this->hasMany(CategoryWidth::class, 'category_width_id', 'id');
    }


}
