<?php

namespace Repositories;

use App;

class MemcacheRepositoryAbstract
{
    private static \Memcached|null $dbConnect = null;

    /**
     * PDO-соединение
     * @return PDO|null
     */
    public static function getDB(): ?\Memcached
    {
        if (null === self::$dbConnect){
            self::$dbConnect = new \Memcached();
            self::$dbConnect->addServer(App::getEnvParam('MEMCACHED_HOST'), App::getEnvParam('MEMCACHED_PORT'));
        }

        return self::$dbConnect;
    }

}