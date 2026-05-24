<?php

namespace Tests\App\Services\DataLayer\Repositories;

use LaravelSferaLibrary\DataLayer\BaseRepository;
use LaravelSferaLibrary\DataLayer\BaseSearch;
use Tests\App\Services\DataLayer\Search\PostSearch;

/**
 * Class ActionLogRepository
 * @package Tests\App\Services\DataLayer\Repositories;
 */

/**
 * Class OnlyForTestRepository
 * @package Tests\App\Services\DataLayer\Repositories
 */
class PostRepository extends BaseRepository
{
    /**
     * @return BaseSearch|PostSearch
     */
    public function search() : PostSearch
    {
        return parent::search();
    }
}
