<?php

namespace Repositories;

use Exception;
use ValueObjects\PdoDataMapVO;

class PostRepository extends PdoRepositoryAbstract implements PdoRepositoryInterface
{
    public string $tableName = "posts";

    /**
     * Создает новую запись в таблице и возвращает автоинкрементный id этой записи
     *
     * @param int $sourceId
     * @param string $postGuidInSourceId
     * @param int $categoryId
     * @param string $link
     * @param string $publicatedAt
     * @param string|null $title
     * @return int|null
     * @throws Exception
     */
    public function create(
        int $sourceId
        , string $postGuidInSourceId
        , int $categoryId
        , string $link
        , string $publicatedAt
        , ?string $title = null
    ): ?int
    {
        $dataMap = [
            new PdoDataMapVO('source_id', $sourceId, \PDO::PARAM_INT),
            new PdoDataMapVO('post_guid_in_source', $postGuidInSourceId, \PDO::PARAM_STR),
            new PdoDataMapVO('category_id', $categoryId, \PDO::PARAM_INT),
            new PdoDataMapVO('title', $title, isset($title) ? \PDO::PARAM_STR : \PDO::PARAM_NULL),
            new PdoDataMapVO('link', $link, \PDO::PARAM_STR),
            new PdoDataMapVO('publicated_at', $publicatedAt, \PDO::PARAM_STR),
        ];

        return parent::insertIntoTable($dataMap);
    }


    /**
     * Поиск статьи по id источника и guid статьи в контексте источника
     *
     * @param int $sourceId
     * @param string $guid
     * @return array|null
     */
    public function findBySourceIdAndGuid(int $sourceId, string $guid): ?array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE source_id = :source_id AND post_guid_in_source = :post_guid_in_source";
        $st = self::getDB()->prepare($sql);
        $st->bindParam(":source_id", $sourceId, \PDO::PARAM_INT);
        $st->bindParam(":post_guid_in_source", $guid, \PDO::PARAM_STR); ;
        $st->execute();

        $result = $st->fetch(\PDO::FETCH_ASSOC);
        if ($result === false) {
            return null;
        }

        return $result;

    }

    /**
     * Возвращает $quantity последних записенй з таблицы новостей
     *
     * @param int $quantity
     * @return array|null
     */
    public function getLastPosts(int $quantity)
    {
        $sql = "SELECT * FROM {$this->tableName} ORDER BY id DESC LIMIT :quantity";
        $st = self::getDB()->prepare($sql);
        $st->bindParam(":quantity", $quantity, \PDO::PARAM_INT);
        $st->execute();

        $result = $st->fetchAll(\PDO::FETCH_ASSOC);
        if (!isset($result[0])) {
            return null;
        }

        return $result;
    }
}