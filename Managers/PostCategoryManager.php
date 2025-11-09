<?php

namespace Managers;

use Exception;
use Models\PostCategory;
use Models\PostSource;
use Repositories\PdoRepositoryInterface;
use Repositories\PostCategoryRepository;
use Repositories\PostSourceRepository;

/**
 * Связующий класс-менеджер между моделью и репозиторием
 */
class PostCategoryManager extends PdoModelManagerAbstract
{

    public function __construct()
    {
        $this->repository = new PostCategoryRepository();
    }


    /**
     * Создает новый ранее не известный источник
     *
     * @param PostCategory $postCategory
     * @return PostCategory
     * @throws Exception
     */
    public function create(PostCategory $postCategory): PostCategory
    {
        if (isset($rssSource->id)) {
            throw new Exception('Запрещено передавать id при создании нового Источника новостей!');
        }

        $id = $this->repository->create(code: $postCategory->code, title: $postCategory->title);
        $postCategory->id = $id;

        return $postCategory;
    }

    /**
     * Поиск Категории статей по коду
     *
     * @param string $code
     * @return PostCategory|null
     */
    public function findByCode(string $code)
    {
        $row = $this->repository->findByCode(code: $code);

        if (!isset($row)) {
            return null;
        }

        return new PostCategory(code: $row['code'], title: $row['title'], id: $row['id']);
    }

    /**
     * Поиск Категории статей по id
     *
     * @param int $id
     * @return PostCategory|null
     */
    public function findById(int $id): ?PostCategory
    {
        $row = $this->repository->findById(id: $id);

        if (!isset($row)) {
            return null;
        }

        return new PostCategory(code: $row['code'], title: $row['title'], id: $row['id']);
    }

    /**
     * @return array
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }
}