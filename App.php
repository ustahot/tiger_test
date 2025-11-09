<?php
declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

class App
{
    private static ?array $env = null; // Первичные параметры приложения (singleton)

    /**
     * Первичная иниуиализация приложения
     *
     * @return void
     */
    public static function init()
    {
    }

    /**
     * Возвращает значение первичного параметра прилдожения, прописанное в app.ini
     *
     * @param string $paramName
     * @return mixed|null
     */
    public static function getEnvParam(string $paramName)
    {
        if (null === self::$env) {
            static::$env = parse_ini_file(__DIR__ . '/app.ini');
        }

        return static::$env[$paramName] ?? null;
    }
}