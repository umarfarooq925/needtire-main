<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Width extends Model
{
    use HasFactory;

    protected $fillable = [
        'width'
    ];


    public function ratio()
    {
        return $this->hasMany(Ratio::class,'width_id','id');
    }

    public function rim()
    {
        return $this->hasMany(Rim::class,'width_id','id');
    }
}
