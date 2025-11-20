<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductWareHouseStock extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'wOne', 'wTwo', 'wThree', 'wFour', 'wFive', 'wSix'];
}
