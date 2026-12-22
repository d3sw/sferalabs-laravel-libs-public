<?php

namespace LaravelSferaLibrary\DataLayer\Relations;

class BelongsToRelation extends BaseRelation
{
    public string $entity;
    public string $foreignKey;
    public ?string $ownerKey;

    /**
     * BelongsToRelation constructor.
     * @param string $entity
     * @param string $foreignKey
     * @param string|null $ownerKey
     */
    function __construct(string $entity, string $foreignKey, ?string $ownerKey = null)
    {
        $this->entity = $entity;
        $this->foreignKey = $foreignKey;
        $this->ownerKey = $ownerKey;
    }
}
