<?php

namespace App\Providers;

use App\Helper\NeedTireHelper;
use Illuminate\Support\ServiceProvider;

class NeedTireServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('nt',function(){
            return new NeedTireHelper();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {

    }
}
