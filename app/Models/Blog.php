<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillabke = [
        'blog_category_id',
        'title',
        'thumbnail',
        'slug',
        'meta_keywords',
        'meta_description',
        'body',
        'status',
    ];



    /**
     * Get the category that owns the Blog
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(BlogCategories::class, 'blog_category_id', 'id');
    }
}
