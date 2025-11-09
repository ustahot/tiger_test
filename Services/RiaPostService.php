<?php
declare(strict_types=1);

namespace Services;

use Services\PostServiceInterface;
use ValueObjects\PostVO;

class RiaPostService implements PostServiceInterface
{

    /**
     * @inheritDoc
     */
    private function getContentFromSource(): ?string
    {
        return file_get_contents('https://ria.ru/export/rss2/archive/index.xml');
    }

    /**
     * @return PostVO[]|null
     */
    public function getPosts(): ?array
    {
        // Парсим XML в объект SimpleXMLElement. Посмотроел текущий источник РИА. Размер получаемого XML разумный. Оптимизацию занимаемой памяти пока не делаю
        $data = simplexml_load_string(
            str_replace('&', '&amp;' // Костыль от паразитного амперсанда, url-ах исходного XML. Иначе XML не парсится
                , $this->getContentFromSource()
            )
        );

        if (!isset($data->channel->item) || !($data->channel->item instanceof \SimpleXMLElement)) {
            return null;
        }

        $result = [];
        foreach ($data->channel->item as $item) {

            // Костыль для создания фейковых категорий, т.к. из предоставленного источника приходит всегда одна
            $rand = mt_rand(min: 1, max: 3);
            if ($rand === 1) {
                $item->category = 'Первая фейковая категория';
            } elseif ($rand === 2) {
                $item->category = 'Вторая фейковая категория';
            }

            $result[] = new PostVO(
                guid: (string) $item->guid
                , category:(string) $item->category
                , title:(string) $item->title
                , link:(string) $item->link
                , publicatedAt:(string) $item->pubDate
            );
        }

        return $result;
    }
}