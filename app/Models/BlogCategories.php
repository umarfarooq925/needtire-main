<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogCategories extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillabke = [
        'category_name',
        'category_image',
        'slug',
        'meta_keywords',
        'meta_description',
        'status',
    ];


    /**
     * Get all of the blogs for the BlogCategories
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'blog_category_id', 'id');
    }
}
