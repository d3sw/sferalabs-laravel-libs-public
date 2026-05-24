<?php

namespace LaravelSferaLibrary\Rest;

use LaravelSferaLibrary\DataLayer\BaseEntity;
use LaravelSferaLibrary\DataLayer\BaseRepository;
use LaravelSferaLibrary\Exceptions\NotFoundException;
use LaravelSferaLibrary\Exceptions\ValidationException;

class RestService
{
    /**
     * @var BaseRepository
     */
    protected BaseRepository $repository;

    /**
     * RestService constructor.
     * @param BaseRepository $repository
     */
    public function __construct(BaseRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param int $id
     * @return BaseEntity|null
     */
    public function read(int $id) : ?BaseEntity
    {
        return $this->repository->search()->byId($id)->first();
    }

    /**
     * @param array $data
     * @return BaseEntity|null
     * @throws ValidationException
     */
    public function createByArray(array $data) : ?BaseEntity
    {
        return $this->repository->createFromArray($data);
    }

    /**
     * @param int $userId
     * @param array $data
     * @return BaseEntity|null
     * @throws NotFoundException
     * @throws ValidationException
     */
    public function updateByArray(int $userId, array $data) : ?BaseEntity
    {
        return $this->repository->updateByArray($userId, $data);
    }

    /**
     * @param int $userId
     * @return bool
     */
    public function delete(int $userId) : bool
    {
        return $this->repository->delete($userId);
    }
}
