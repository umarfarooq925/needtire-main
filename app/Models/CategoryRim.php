<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryRim extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'category_width_id',
        'category_ratio_id',
        'category_rim',
    ];

    /**
     * Get the category that owns the CategoryRim
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * Get the categoryWidth that owns the CategoryRim
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categoryWidth()
    {
        return $this->belongsTo(CategoryWidth::class, 'category_width_id', 'id');
    }

    /**
     * Get the categoryRatio that owns the CategoryRim
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categoryRatio()
    {
        return $this->belongsTo(CategoryRatio::class, 'category_ratio_id', 'id');
    }
}
