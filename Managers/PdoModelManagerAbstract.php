<?php

namespace Managers;

use Repositories\PdoRepositoryInterface;

class PdoModelManagerAbstract
{
    protected PdoRepositoryInterface $repository;
}