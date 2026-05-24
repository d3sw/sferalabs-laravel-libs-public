<?php

namespace LaravelSferaLibrary\DataLayer;

class Factory
{
    /**
     * @var array
     */
    protected array $repositoriesMap;

    /**
     * @var array
     */
    protected array $searchMap;

    /**
     * Factory constructor.
     * @param array $repositoriesMap
     * @param array $searchMap
     */
    public function __construct(array $repositoriesMap, array $searchMap)
    {
        $this->repositoriesMap = $repositoriesMap;
        $this->searchMap = $searchMap;
    }

    /**
     * @param string $entityClassName
     * @return BaseRepository
     */
    public function repository(string $entityClassName) : BaseRepository
    {
        $className = $this->resolveRepositoryClass($entityClassName);

        return new $className($entityClassName);
    }

    /**
     * @param string $entityClassName
     * @return BaseSearch
     */
    public function search(string $entityClassName) : BaseSearch
    {
        $className = $this->resolveSearchClass($entityClassName);

        return new $className($entityClassName);
    }

    /**
     * @param string $entityClassName
     * @return string
     */
    public function resolveRepositoryClass(string $entityClassName) : string
    {
        if(!$class = array_search($entityClassName, $this->repositoriesMap)){
            $class = BaseRepository::class;
        }

        return $class;
    }

    /**
     * @param string $entityClassName
     * @return string
     */
    public function resolveSearchClass(string $entityClassName) : string
    {
        if(!$class = array_search($entityClassName, $this->searchMap)){
            $class = BaseSearch::class;
        }

        return $class;
    }

    /**
     * @param string $repositoryClass
     * @return string|null
     */
    public function resolveEntityClassByRepositoryClass(string $repositoryClass) : ?string
    {
        return $this->repositoriesMap[$repositoryClass] ?? null;
    }

    /**
     * @param string $searchClass
     * @return string|null
     */
    public function resolveEntityClassBySearchClass(string $searchClass) : ?string
    {
        return $this->searchMap[$searchClass] ?? null;
    }
}
