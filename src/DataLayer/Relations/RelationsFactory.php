<?php

namespace LaravelSferaLibrary\DataLayer\Relations;

class RelationsFactory
{
    /**
     * @param string $entity
     * @param string $table
     * @param string $foreignPivotKey
     * @param string $relatedPivotKey
     * @param string|null $parentKey
     * @param string|null $relatedKey
     * @return BelongsToManyRelation
     */
    public static function belongsToMany(string $entity, string $table, string $foreignPivotKey, string $relatedPivotKey,
                         ?string $parentKey = null, ?string $relatedKey = null) : BelongsToManyRelation
    {
        return new BelongsToManyRelation($entity, $table, $foreignPivotKey, $relatedPivotKey, $parentKey, $relatedKey);
    }

    /**
     * @param string $entity
     * @param string $foreignKey
     * @param string|null $ownerKey
     * @return BelongsToRelation
     */
    public static function belongsTo(string $entity, string $foreignKey, ?string $ownerKey = null) : BelongsToRelation
    {
        return new BelongsToRelation($entity, $foreignKey, $ownerKey);
    }

    /**
     * @param string $entity
     * @param string $foreignKey
     * @param string|null $localKey
     * @return HasManyRelation
     */
    public static function hasMany(string $entity, string $foreignKey, ?string $localKey = null) : HasManyRelation
    {
        return new HasManyRelation($entity, $foreignKey, $localKey);
    }

    /**
     * @param string $entity
     * @param string $foreignKey
     * @return HasOneRelation
     */
    public static function hasOne(string $entity, string $foreignKey) : HasOneRelation
    {
        return new HasOneRelation($entity, $foreignKey);
    }

    /**
     * @param string $related
     * @param string $through
     * @param string|null $firstKey
     * @param string|null $secondKey
     * @param string|null $localKey
     * @param string|null $secondLocalKey
     * @return HasManyThroughRelation
     */
    public static function HasManyThrough(
        string $related,
        string $through,
        ?string $firstKey = null,
        ?string $secondKey = null,
        ?string $localKey = null,
        ?string $secondLocalKey = null
    ): HasManyThroughRelation {
        return new HasManyThroughRelation($related, $through, $firstKey, $secondKey, $localKey, $secondLocalKey);
    }
}
