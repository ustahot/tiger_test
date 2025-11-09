<?php

namespace Managers;

use Exception;
use Models\PostSource;
use Models\SourceSubscribe;
use Repositories\PdoRepositoryInterface;
use Repositories\PostSourceRepository;

/**
 * Связующий класс-менеджер между моделью и репозиторием
 */
class PostSourceManager extends PdoModelManagerAbstract
{

    public function __construct()
    {
        $this->repository = new PostSourceRepository();
    }

    /**
     * Поиск источника по экземпляру кдасса-модели'
     *
     * @param PostSource $postSource
     * @return PostSource|null
     */
    public function findByModel(PostSource $postSource): ?PostSource
    {
        $row = $this->repository->findByCode(code: $postSource->code);

        if (!isset($row)) {
            return null;
        }

        return new PostSource(code: $row['code'], title: $row['title'], service: $postSource->service, id: $row['id']);
    }

    /**
     * Возвращает источник новостей по его id
     *
     * @param int $id
     * @return PostSource|null
     */
    public function findById(int $id): ?PostSource
    {
        $row = $this->repository->findById(id: $id);

        if (!isset($row)) {
            return null;
        }

        $postSource = SourceSubscribe::getPostSourceByCode($row['code']);
        $postSource->id = $id;

        return $postSource;
    }


    /**
     * Создает новый ранее не известный источник
     *
     * @param PostSource $postSource
     * @return PostSource
     * @throws Exception
     */
    public function create(PostSource $postSource): PostSource
    {
        if (isset($postSource->id)) {
            throw new Exception('Запрещено передавать id при создании нового RSS-источника!');
        }

        $id = $this->repository->create(code: $postSource->code, title: $postSource->title);
        $postSource->id = $id;

        return $postSource;
    }
}