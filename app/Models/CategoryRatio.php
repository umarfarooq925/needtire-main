<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryRatio extends Model
{
    use HasFactory;


    protected $fillable = [
        'category_id',
        'category_width_id',
        'category_ratio',
    ];


    /**
     * Get the category that owns the CategoryRatio
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * Get the categoryWidth that owns the CategoryRatio
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categoryWidth()
    {
        return $this->belongsTo(CategoryWidth::class, 'category_width_id', 'id');
    }

    /**
     * Get all of the categoryRims for the CategoryRatio
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function categoryRims()
    {
        return $this->hasMany(CategoryRatio::class, 'category_ratio_id', 'id');
    }
}
