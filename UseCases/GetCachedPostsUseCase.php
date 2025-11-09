<?php

namespace UseCases;

use Managers\PostManager;

class GetCachedPostsUseCase implements UseCaseInterface
{

    /**
     * @return string
     */
    public function do(): string
    {
        $postManager = new PostManager();

        return $postManager->getCached();
    }
}