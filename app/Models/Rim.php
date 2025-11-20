<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rim extends Model
{
    use HasFactory;

    protected $fillable = [
        'ratio_id',
        'width_id',
        'rim'
    ];


    public function ratio()
    {
        return $this->belongsTo(Ratio::class);
    }

    public function width()
    {
        return $this->belongsTo(Width::class);
    }
}
