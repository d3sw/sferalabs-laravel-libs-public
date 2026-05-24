<?php

namespace LaravelSferaLibrary\ServiceProviders;

use Illuminate\Support\ServiceProvider;
use LaravelSferaLibrary\DataLayer\Factory;

abstract class DataLayerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->app->when(Factory::class)
            ->needs('$repositoriesMap')
            ->give($this->getRepositoriesMap());

        $this->app->when(Factory::class)
            ->needs('$searchMap')
            ->give($this->getSearchMap());
    }

    /**
     * @return array
     */
    abstract function getSearchMap() : array;

    /**
     * @return array
     */
    abstract function getRepositoriesMap() : array;
}
