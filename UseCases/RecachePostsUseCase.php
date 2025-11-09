<?php

namespace UseCases;

use Managers\PostManager;

class RecachePostsUseCase implements UseCaseInterface
{

    /**
     * @return mixed
     */
    public function do(): mixed
    {
        $postManager = new PostManager();
        $postManager->recache();

        return null;
    }
}