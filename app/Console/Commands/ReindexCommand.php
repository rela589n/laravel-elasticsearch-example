<?php

namespace App\Console\Commands;

use App\Models\Articles\Article;
use Elasticsearch\Client;
use Illuminate\Console\Command;

class ReindexCommand extends Command
{
    protected $signature = 'search:reindex';

    protected $description = 'Indexes all articles to Elasticsearch';

    private Client $elasticsearch;

    public function __construct(Client $elasticsearch)
    {
        parent::__construct();
        $this->elasticsearch = $elasticsearch;
    }

    public function handle(): void
    {
        $this->info('Indexing all articles. This might take a while...');

        foreach (Article::cursor() as $article) {
            $this->elasticsearch->index(
                [
                    'index' => $article->getSearchIndex(),
                    'type' => $article->getSearchType(),
                    'id' => $article->getKey(),
                    'body' => $article->toSearchArray(),
                ]
            );

            $this->output->write('.');
        }

        $this->info('\nDone!');
    }
}
