<?php

namespace Requests;

interface RequestInterface
{
    public function getValidated(): array;
}