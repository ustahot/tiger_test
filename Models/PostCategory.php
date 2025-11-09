<?php
declare(strict_types=1);

namespace Models;

class PostCategory extends ModelAbstract
{
    public function __construct(
        readonly public string $code
        , readonly public string $title
        , public ?int $id = null
    )
    {
    }
}