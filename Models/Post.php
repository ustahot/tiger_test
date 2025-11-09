<?php

namespace Models;

use Models\ModelAbstract;

/**
 * Статьи, новости и т.п.
 */
class Post extends ModelAbstract
{
    public function __construct(
        readonly public PostSource $source // Источник, из которого статья попала к нам
        , readonly public string $postGuidInSource // GUID статьи в конексте источника
        , readonly public PostCategory $category // Категория статьи
        , readonly public ?string $title // Заголовок статьи
        , readonly public string $link // Ссылка на саму статью
        , readonly public string $publicatedAt // Время публикации статьи по данным из источника
        , public ?int $id = null
    )
    {
    }
}