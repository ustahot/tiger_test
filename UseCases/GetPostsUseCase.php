<?php
declare(strict_types=1);

namespace UseCases;

use Exception;
use Managers\PostCategoryManager;
use Managers\PostManager;
use Managers\PostSourceManager;
use Models\Post;
use Models\PostCategory;
use Models\PostSource;
use Models\SourceSubscribe;
use ValueObjects\PostVO;

class GetPostsUseCase implements UseCaseInterface
{

    private array $sources;

    public function __construct()
    {
        $this->sources = SourceSubscribe::getAllSubscribes();
    }

    /**
     * Получает статьи из внешних источников
     *
     * @return int
     * @throws Exception
     */
    public function do(): int
    {

        $entityManager = new PostSourceManager();

        $count = 0;
        foreach ($this->sources as $source) {

            $storedSource = $entityManager->findByModel(postSource: $source);

            // Если ранее из этого источника новости не забирались, запоминаем этот источник
            if (!isset($storedSource)) {
                $source = $entityManager->create($source);
            } else {
                $source = $storedSource;
            }

            $dataArray = $source->service->getPosts();
            $count += $this->storeData($source, $dataArray);

        }

        return $count;
    }

    /**
     * Запись данных с новостями в БД
     *
     * @param PostSource $postSource
     * @param PostVO[] $data
     * @return int
     * @throws Exception
     */
    private function storeData(PostSource $postSource, array $data): int
    {

        $postCategoryManager = new PostCategoryManager();
        $postManager = new PostManager();

        $count = 0;
        foreach ($data as $postVO) {

            if ( !($postVO instanceof PostVO) ) {
                throw new Exception('При импорте новостей из источника, пришли данные, не соответствующее классу PostVO');
            }

            $storedPost = $postManager->findBySourceAndGuid($postSource, $postVO->guid);

            // если в пришедших данных попалась Статья, которую мы ранее загружали, пропускаем её
            if (isset($storedPost)) {
                continue;
            }

            $category = $postCategoryManager->findByCode(code: $postVO->category);
            if (!isset($category)) {
                $category = new PostCategory(code: $postVO->category, title: $postVO->category);
                $category = $postCategoryManager->create(postCategory:  $category); // Переопределяем объект, т.к. после сохранения в БД у него появляется id
            }

            $post = new Post(
                source: $postSource,
                postGuidInSource: $postVO->guid,
                category: $category,
                title: $postVO->title,
                link: $postVO->link,
                publicatedAt: $postVO->publicatedAt
            );

            $postId = $postManager->create(post: $post);

            if (isset($postId)) {
                $count++;
            }

            // Защита от слишком большой порции новых статей
            if ($count > 100) {
                break;
            }
        }

        return $count;
    }

}