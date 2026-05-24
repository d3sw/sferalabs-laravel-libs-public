<?php

namespace Tests\App\Modules\WorkingExample\Controllers;

use LaravelSferaLibrary\DataLayer\Factory;
use LaravelSferaLibrary\Rest\RestService;
use Tests\App\Modules\WorkingExample\Services\PostsService;
use Tests\App\Services\DataLayer\Entities\PostEntity;

class PostsCrudController extends RestController
{
    /**
     * @var RestService|PostsService
     */
    protected RestService $service;

    /**
     * PostsCrudController constructor.
     */
    public function __construct()
    {
        if(1){
            $this->service = app(PostsService::class);
        } else {
            parent::__construct(app(Factory::class), [
                'posts' => PostEntity::class
            ], 'posts');
        }
    }
}
