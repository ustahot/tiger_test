<?php

namespace Responses\Category;

class GetAll
{

    public function __construct(readonly private array $response)
    {
    }

    public function toJson(): false|string
    {
        return json_encode($this->response);
    }

}