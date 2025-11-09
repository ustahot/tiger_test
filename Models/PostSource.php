<?php
declare(strict_types=1);

namespace Models;

use services\PostServiceInterface;

/**
 * Модель (сущность) RSS-источника
 */
class PostSource extends ModelAbstract
{
    /**
     * @param string $code Уникальный код источника, для инлексации
     * @param string $title Человекопонятное название источника (произвольное-необязательное)
     * @param PostServiceInterface $service
     * @param int|null $id если источник новый, то id ему будет присвоен при сохраниении в БД
     */
    public function __construct(
        readonly public string                 $code
        , readonly public string               $title
        , readonly public PostServiceInterface $service
        , public ?int                          $id = null
    )
    {
    }

}