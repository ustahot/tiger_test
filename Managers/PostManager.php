<?php

namespace Managers;

use Exception;
use Models\Post;
use Models\PostSource;
use Repositories\PdoRepositoryAbstract;
use Repositories\PostCacheRepository;
use Repositories\PostCategoryRepository;
use Repositories\PostRepository;
use Repositories\PostSourceRepository;
use ValueObjects\PdoDataMapVO;

/**
 * Связующий класс-менеджер между моделью и репозиторие
 */
class PostManager extends PdoModelManagerAbstract
{

    public function __construct()
    {
        $this->repository = new PostRepository();
    }

    /**
     * @throws Exception
     */
    public function create(Post $post): ?int
    {
        if (isset($rssSource->id)) {
            throw new Exception('Запрещено передавать id при создании новой Статьи!');
        }

        $publicatedAt = date("Y-m-d H:i:s", strtotime($post->publicatedAt));

        return $this->repository->create(
            sourceId: $post->source->id
            , postGuidInSourceId: $post->postGuidInSource
            , categoryId: $post->category->id
            , link: $post->link
            , publicatedAt: $publicatedAt
            , title: $post->title
        );
    }

    /**
     * Поиск Статьи по источнику и guid, в контексте источника
     *
     * @param PostSource $postSource
     * @param string $guid
     * @return Post|null
     */
    public function findBySourceAndGuid(PostSource $postSource, string $guid): ?Post
    {
        $row = $this->repository->findBySourceIdAndGuid($postSource->id, $guid);

        if (!isset($row)) {
            return null;
        }

        $categoryManager = new PostCategoryManager();

        return new Post(
            source: $postSource,
            postGuidInSource: $row['post_guid_in_source'],
            category: $categoryManager->findById($row['category_id']),
            title: $row['title'],
            link: $row['link'],
            publicatedAt: $row['publicated_at'],
            id: $row['id']
        );
    }

    /**
     * Оюновляет кэш статей
     *
     * @return void
     */
    public function recache(): void
    {
        $postSourceManager = new PostSourceManager();
        $postCategoryManager = new PostCategoryManager();
        $postRepository = new PostRepository();
        $rows = $postRepository->getLastPosts(\App::getEnvParam('POST_QUANTITY_FOR_CACHE'));

        $targetArray = [];
        foreach ($rows as $row) {
            $targetArray[] = [
                'source_title' => $postSourceManager->findById(id: $row['source_id'])->title
                , 'category_title' => $postCategoryManager->findById($row['category_id'])->title
                , 'post_title' => $row['title']
                , 'link' => $row['link']
                , 'publicated_at' => $row['publicated_at']
            ];
        }

        $cacheRepository = new PostCacheRepository();
        $cacheRepository->storeArrayPostsAsJson($targetArray);

    }

    /**
     * @return string
     */
    public function getCached(): string
    {
        $cacheRepository = new PostCacheRepository();

        return $cacheRepository->getStoredPostsJson();
    }

    /**
     * @param array $filter
     * @return array
     */
    public function getRawByFilter(array $filter): array
    {
        $postRepository = new PostRepository();
        $postSourceRepository = new PostSourceRepository();
        $postCategoryRepository = new PostCategoryRepository();

        $where = 'TRUE';
        $bindings = [];

        if (isset($filter['category'])) {
            $where .= ' AND post_categories.code = :category_code';
            $bindings[] = [
                'placeholder' => ':category_code',
                'value' => $filter['category'],
                'type' => \PDO::PARAM_STR,
            ];
        }

        if (isset($filter['date'])) {
            $where .= ' AND DATE(posts.publicated_at) = :post_date';
            $bindings[] = [
                'placeholder' => ':post_date',
                'value' => $filter['date'],
                'type' => \PDO::PARAM_STR,
            ];
        }

        $sql = "
            SELECT post_sources.title as source_title
                 , post_categories.title as category_title
                 , posts.title as post_title, posts.link, posts.publicated_at
            FROM posts
                INNER JOIN post_sources ON posts.source_id = post_sources.id
                INNER JOIN post_categories ON posts.category_id = post_categories.id
            WHERE {$where} 
            ORDER BY posts.publicated_at DESC
        ";

        $db = PdoRepositoryAbstract::getDB();
        $stmt = $db->prepare($sql);

        foreach ($bindings as $binding) {
            $stmt->bindValue($binding['placeholder'], $binding['value'], $binding['type']);
        }

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}