<?php
namespace App\Helper;
use Illuminate\Support\Facades\Facade;

class NeedTireFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'nt';
    }
}