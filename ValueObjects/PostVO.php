<?php

namespace ValueObjects;

/**
 * ValueObject Новостей/Статей для унификации формата данных, получаемых из внешних источников (например, из RSS-каналов))
 */
readonly class PostVO
{

    public function __construct(
        public string    $guid
        , public ?string $category
        , public ?string $title
        , public ?string $link
        , public ?string $publicatedAt
    )
    {
    }

}