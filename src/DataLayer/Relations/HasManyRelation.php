<?php

namespace LaravelSferaLibrary\DataLayer\Relations;

class HasManyRelation extends BaseRelation
{
    public string $entity;
    public string $foreignKey;
    public ?string $localKey;

    /**
     * HasManyRelation constructor.
     * @param string $entity
     * @param string $foreignKey
     * @param string|null $localKey
     */
    function __construct(string $entity, string $foreignKey, ?string $localKey = null)
    {
        $this->entity = $entity;
        $this->foreignKey = $foreignKey;
        $this->localKey = $localKey;
    }
}
