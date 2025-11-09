<?php

namespace ValueObjects;

/**
 * ValueObject Датамеппер для PDO-репозиториев
 */
class PdoDataMapVO
{
    public function __construct(
        public string $fieldName
        , public string $value
        , public int $valueType
    )
    {
    }

}