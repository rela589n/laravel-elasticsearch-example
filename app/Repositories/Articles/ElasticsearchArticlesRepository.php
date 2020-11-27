<?php

declare(strict_types=1);

namespace App\Repositories\Articles;

use App\Models\Articles\Article;
use Elasticsearch\Client as ElasticClient;
use Illuminate\Database\Eloquent\Collection;

final class ElasticsearchArticlesRepository implements ArticlesRepository
{
    /** @var \Elasticsearch\Client */
    private $elasticsearch;

    public function __construct(ElasticClient $elasticsearch)
    {
        $this->elasticsearch = $elasticsearch;
    }

    public function search(string $query = ''): Collection
    {
        return Article::search($query)->get();
    }
}
