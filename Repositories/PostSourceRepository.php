<?php
declare(strict_types=1);

namespace Repositories;

use services\PostServiceInterface;
use ValueObjects\PdoDataMapVO;

/**
 * Репозиторий для модели Источника статей
 */

class PostSourceRepository extends PdoRepositoryAbstract implements PdoRepositoryInterface
{

    public string $tableName = "post_sources";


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

}