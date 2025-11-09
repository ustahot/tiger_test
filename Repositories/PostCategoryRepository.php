<?php

namespace Repositories;

use PDO;
use ValueObjects\PdoDataMapVO;


/**
 * Репозиторий для модели Категории статей
 */
class PostCategoryRepository extends PdoRepositoryAbstract implements PdoRepositoryInterface
{
    public string $tableName = "post_categories";

    /**
     * Создает новую запись в таблице и возвращает автоинкрементный id этой записи
     *
     * @param string $code
     * @param string|null $title
     * @return int|null
     * @throws \Exception
     */
    public function create(string $code, ?string $title = null): ?int
    {
        $dataMap = [
            new PdoDataMapVO('code', $code, \PDO::PARAM_STR),
            new PdoDataMapVO('title', $title, isset($title) ? \PDO::PARAM_STR : \PDO::PARAM_NULL)
        ];

        return parent::insertIntoTable($dataMap);
    }

    /**
     * @return array
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->tableName}";
        $st = self::getDB()->prepare($sql);
        $st->execute();

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}