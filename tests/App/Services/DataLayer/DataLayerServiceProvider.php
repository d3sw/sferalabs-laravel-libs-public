<?php

namespace Tests\App\Services\DataLayer;

use Tests\App\Services\DataLayer\Entities\PostEntity;
use Tests\App\Services\DataLayer\Repositories\PostRepository;
use Tests\App\Services\DataLayer\Search\PostSearch;

class DataLayerServiceProvider extends \LaravelSferaLibrary\ServiceProviders\DataLayerServiceProvider
{
    /**
     * @return array
     */
    function getSearchMap() : array
    {
        return [
            PostSearch::class => PostEntity::class
        ];
    }

    /**
     * @return array
     */
    function getRepositoriesMap() : array
    {
        return [
            PostRepository::class => PostEntity::class
        ];
    }
}
