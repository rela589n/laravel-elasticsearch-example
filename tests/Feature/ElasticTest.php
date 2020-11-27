<?php


namespace Tests\Feature;

use App\Models\Articles\Article;
use Elasticsearch\ClientBuilder;
use Tests\TestCase;

class ElasticTest extends TestCase
{
    public function testCreateClient(): void
    {
        $client = ClientBuilder::create()->build();
        dd($client);
    }

    public function testCreateIndex(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();
        $params = [
            'index' => 'my_index',
            'id' => 'my_id2',
            'body' => ['testField' => 'abcd']
        ];

        $response = $client->index($params);
        dd($response);
    }

    public function testGetIndex(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $params = [
            'index' => 'my_index',
            'id' => 'my_id2'
        ];

        $response = $client->get($params);
        dd($response);
    }

    public function testSearchMatch(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $params = [
            'index' => 'my_index',
            'body' => [
                'query' => [
                    'match' => [
                        'testField' => 'abc'
                    ]
                ]
            ]
        ];

        $response = $client->search($params);
        dd($response);
    }

    public function testDeleteDocument(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $params = [
            'index' => 'my_index',
            'id' => 'my_id2'
        ];

        $response = $client->delete($params);
        dd($response);
    }

    public function testMatchAll(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $data = $client->search(
            [
                'index' => 'bank',
                'body' => [
                    'query' => [
                        'match_all' => [
                            'boost' => 1,
                        ],
                    ],
                    'sort' => [
                        'account_number' => 'asc',
                    ],
                    'from' => 10,
                    'size' => 2,
                ],
            ]
        );

        dd($data);
    }


    public function testSearchBool(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $data = $client->search(
            [
                'index' => 'bank',
                'body' => [
                    'query' => [
                        'bool' => [
                            'must_not' => [
                                'match' => [
                                    'state' => 'ID',
                                ],
                            ],
                            'must' => [
                                'match' => [
                                    'age' => 40,
                                ],
                            ],
                        ],
                    ],
                    'sort' => [
                        'account_number' => 'asc',
                    ],
                ],
            ],
        );

        dd($data);
    }

    public function testSearchFilterRange(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $data = $client->search(
            [
                'index' => 'bank',
                'body' => [
                    'query' => [
                        'bool' => [
                            'must' => [
                                'match' => [
                                    'age' => 40,
                                ],
                            ],
                            'filter' => [
                                'range' => [
                                    'balance' => [
                                        'gte' => 33000,
                                        'lte' => 35000,
                                    ],
                                ],
                            ]
                        ],
                    ],
                    'sort' => [
                        'account_number' => 'asc',
                    ],
                ],
            ],
        );

        dd($data);
    }

    public function testAggregations(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $data = $client->search(
            [
                'index' => 'bank',
                'body' => [
                    'size' => 0,
                    'aggs' => [
                        'group_by_state' => [
                            'terms' => [
                                'field' => 'state.keyword',
                            ],
                        ],
                    ],
                ],
            ],
        );

        dump($data);
        self::assertTrue(isset($data['aggregations']['group_by_state']));
    }

    public function testSearchWithoutCountingHits(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $data = $client->search(
            [
                'index' => 'bank',
                'body' => [
                    'track_total_hits' => false,
                    'from' => 3,
                    'size' => 1,
                ]
            ]
        );

        dump($data);
        self::assertFalse(isset($data['hits']['total']));
    }

    public function testCheckPresence(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $data = $client->search(
            [
                'index' => 'bank',
                'body' => [
                    'size' => 0,
                    'terminate_after' => 1,
                ],
            ]
        );

        dump($data);
        self::assertTrue($data['terminated_early']);
        self::assertTrue($data['hits']['total']['value'] > 0);
    }

    public function testGetAllArticles(): void
    {
        $client = ClientBuilder::create()->setHosts(['elastic:9200'])->build();

        $data = $client->search(
            [
                'index' => 'articles',
                'body' => [
                    'query' => [
                        'match_all' => [
                            'boost' => 1
                        ]
                    ],
                ],
            ]
        );

        dd($data);
    }

    public function testSearchNearestToGeoPoint(): void
    {
        $models = Article::nearestTo(-82, 107, 1000)->execute()->models();

        dd($models);
    }
}
