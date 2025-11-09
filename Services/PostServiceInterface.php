<?php
declare(strict_types=1);

namespace Services;

use ValueObjects\PostVO;

interface PostServiceInterface
{
    /**
     * Получить xml из RSS-источника
     *
     * @return PostVO[]|null
     */
    public function getPosts(): ?array;

}