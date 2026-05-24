<?php

namespace Tests;

use Illuminate\Support\ServiceProvider;
use Tests\App\Modules\WorkingExample\ModuleServiceProvider;

class TestPackageServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->app->register(ModuleServiceProvider::class);
    }
}
