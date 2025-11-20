<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ratio extends Model
{
    use HasFactory;

    protected $fillable = [
        'width_id',
        'ratio'
    ];

    public function width()
    {
        return $this->belongsTo(Width::class);
    }

    public function Rim()
    {
        return $this->hasMany(Rim::class,'rim_id','id');
    }
}
