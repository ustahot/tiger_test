<?php

namespace Responses\Post;

class GetByFilterResponse
{

    public function __construct(readonly private array $response)
    {
    }

    public function toJson(): false|string
    {
        return json_encode($this->response);
    }

}