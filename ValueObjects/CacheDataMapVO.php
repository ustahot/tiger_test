<?php

namespace ValueObjects;

/**
 * ValueObject Датамеппер для кэш-репозиториев
 */
class CacheDataMapVO
{
    public function __construct(
        public string $key
        , public string $value
        , public int $valueType
    )
    {
    }

}