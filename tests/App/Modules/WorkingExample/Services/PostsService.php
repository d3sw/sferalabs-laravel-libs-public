<?php

namespace Tests\App\Modules\WorkingExample\Services;

use LaravelSferaLibrary\DataLayer\BaseEntity;
use LaravelSferaLibrary\DataLayer\BaseRepository;
use LaravelSferaLibrary\Rest\RestService;
use Tests\App\Services\DataLayer\Entities\PostEntity;
use Tests\App\Services\DataLayer\Repositories\PostRepository;

class PostsService extends RestService
{
    /**
     * @var PostRepository|BaseRepository
     */
    protected BaseRepository $repository;

    /**
     * PostsService constructor.
     * @param PostRepository $repository
     */
    public function __construct(PostRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param int $id
     * @return PostEntity|BaseEntity|null
     */
    public function read(int $id) : ?PostEntity
    {
        return $this->repository->search()->byId($id)->withUser()->first();
    }
}
