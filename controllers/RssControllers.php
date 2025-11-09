<?php
declare(strict_types=1);

namespace controllers;

use Managers\PostCategoryManager;
use Repositories\PostCacheRepository;
use Requests\GetPostsByFilterRequest;
use Responses\Post\GetByFilterResponse;
use UseCases\GetCachedPostsUseCase;
use UseCases\GetPostsByFilterUseCase;
use UseCases\GetPostsUseCase;
use UseCases\RecachePostsUseCase;

class RssControllers
{

    /**
     * Получение статей из источников
     *
     * @throws \Exception
     */
    public function getRss(): int
    {
        $useCase = new GetPostsUseCase();

        return $useCase->do();
    }

    /**
     * Обновляет кэш статей
     *
     * @return void
     */
    public function recache(): void
    {
        $useCase = new RecachePostsUseCase();
        $useCase->do();
    }

    /**
     * Возвращает json с закэшированными статьями
     *
     * @return string
     */
    public function getCachedPosts(): string
    {
        $useCase = new GetCachedPostsUseCase();

        return $useCase->do();
    }

    /**
     * Получить статьи по фильтру
     *
     * @throws \Exception
     */
    public function getPostsByFilter(array $request): false|string
    {
        $request = new GetPostsByFilterRequest($request); // Кастомизируем request под текущий метод и, вместе с этим, валидируем его
        $useCase = new GetPostsByFilterUseCase(
            $request->getValidated()
        );
        $response = new GetByFilterResponse(
            $useCase->do()
        );

        return $response->toJson();
    }

}