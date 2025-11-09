<?php

namespace controllers;

use Managers\PostCategoryManager;
use Responses\Category\GetAll;

class PostCategoryController
{
    /**
     * Возвращает все категории
     *
     * @return false|string
     */
    public function getAll(): false|string
    {
        $manager = new PostCategoryManager();

        return new GetAll($manager->getAll())->toJson();
    }

}