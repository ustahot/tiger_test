<?php

namespace UseCases;

use Managers\PostManager;
use UseCases\UseCaseInterface;

class GetPostsByFilterUseCase implements UseCaseInterface
{

    /**
     * @param array $validated Отвалидированные параметры фильтра
     */
    public function __construct(readonly private array $validated)
    {
    }

    /**
     * Возвращает массив стетей, с учетом фильтра
     *
     * @return mixed
     */
    public function do(): array
    {
        $postManager = new PostManager();

        return $postManager->getRawByFilter($this->validated);
    }
}