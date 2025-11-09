<?php
declare(strict_types=1);

namespace Repositories;

use Repositories\MemcacheRepositoryAbstract;

class PostCacheRepository extends MemcacheRepositoryAbstract
{

    /**
     * Формирует новое состояние кэша
     *
     * @param array $posts
     * @return void
     */
    public function storeArrayPostsAsJson(array $posts): void
    {
        $cacheDb = self::getDB();
        $cacheDb->set($this->getPostsKeyName(), json_encode($posts, JSON_UNESCAPED_UNICODE)
            , (int)\App::getEnvParam('EXPIRATION_CACHE_TIME_SECONDS'));
    }

    /**
     * Возвращает текущее состояние кэша
     *
     * @return string|false
     */
    public function getStoredPostsJson(): string|false
    {
        $cacheDb = self::getDB();

        return $cacheDb->get($this->getPostsKeyName());
    }

    /**
     * Возвращает ключ для хранения кэша статей
     *
     * @return string
     */
    private function getPostsKeyName(): string
    {
        return 'POST_JSON';
    }
}