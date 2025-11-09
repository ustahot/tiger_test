<?php

namespace Repositories;

interface PdoRepositoryInterface
{
    public static function getDB(): ?\PDO;
}