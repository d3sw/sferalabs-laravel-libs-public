<?php

namespace Tests\App\Modules\WorkingExample;

use LaravelSferaLibrary\ServiceProviders\RouteServiceProvider;
use Tests\App\Modules\WorkingExample\Controllers\PostsCrudController;
use Tests\App\Modules\WorkingExample\Controllers\OtherController;
use Illuminate\Routing\Router;
use Tests\App\Modules\WorkingExample\Controllers\RestController;

class RoutesServiceProvider extends RouteServiceProvider
{
    public function boot()
    {
        $this->map();

        parent::boot();
    }

    public function map()
    {
        $this->registerApiRoutes('WorkingExample', function(Router $router){
            $router->get('/posts/{id}',[PostsCrudController::class, 'read']);
            $router->post('/posts',[PostsCrudController::class, 'create']);
            $router->post('/posts/{id}',[PostsCrudController::class, 'update']);
            $router->delete('/posts/{id}',[PostsCrudController::class, 'delete']);

            $router->get('/other/{method}',[OtherController::class, 'execute']);

        }, self::ROUTE_VERSION_ONE, []);
    }
}
