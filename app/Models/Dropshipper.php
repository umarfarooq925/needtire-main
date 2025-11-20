<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dropshipper extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'dob',
        'email',
        'comp_name',
        'st_address',
        'city',
        'post_code',
        'state_province',
        'country',
        'number',
        'fax_number',
        'find_us',
        'info',
        'status'
    ];
}
