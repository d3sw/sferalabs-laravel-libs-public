<?php

namespace Tests\App\Modules\WorkingExample;

use Illuminate\Support\ServiceProvider;
use Tests\App\Services\DataLayer\DataLayerServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->app->register(RoutesServiceProvider::class);
        $this->app->register(DataLayerServiceProvider::class);
    }
}
