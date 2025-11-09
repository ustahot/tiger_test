<?php
declare(strict_types=1);

namespace Models;

use Services\RiaPostService;

/**
 * Модель подписок на RSS-источники
 */
class SourceSubscribe
{

    private static ?array $subscribes = null;

    private function __construct()
    {
    }

    /**
     * Возвращает все подписки
     *
     * @return PostSource[]
     */
    public static function getAllSubscribes(): array
    {
        // Тут регистрируются все Rss-источники, из которых необходимо забирать новости
        if (null === static::$subscribes) {
            static::$subscribes = [];

            self::registerSubscribe( new PostSource(code: 'ria' , title: 'РИА', service: new RiaPostService()) );
            //self::registerSubscribe( new PostSource('tass' ,'ТАСС', new TassRssService()) ); // Для примера, как бы выглядела регистрация ещё одного источника, если бы он был
            //self::registerSubscribe( new PostSource('pravda' ,'ПРАВДА', new PravdaRssService()) ); // Для примера, как бы выглядела регистрация ещё одного источника, если бы он был
            //self::registerSubscribe( new PostSource('krivda' ,'КРИВДА', new PravdaRssService()) ); // Для примера, как бы выглядела регистрация ещё одного источника, если бы он был
        }

        return static::$subscribes;
    }


    /**
     * Регистрирует подписку на источник
     *
     * @param PostSource $source
     * @return void
     */
    private static function registerSubscribe(PostSource $source): void
    {
        static::$subscribes[$source->code] = $source;
    }

    /**
     * @param string $code
     * @return PostSource|null
     */
    public static function getPostSourceByCode(string $code): ?PostSource
    {
        return static::getAllSubscribes()[$code] ?? null;
    }
}