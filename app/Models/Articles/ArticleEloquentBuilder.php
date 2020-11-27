<?php

declare(strict_types=1);

namespace App\Models\Articles;

use ElasticScoutDriverPlus\Builders\SearchRequestBuilder;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property Article $model
 */
final class ArticleEloquentBuilder extends Builder
{
    public function nearestTo(float $latitude, float $longitude, float $distance): SearchRequestBuilder
    {
        return $this->model::boolSearch()->filter(
            'geo_distance',
            [
                'distance' => $distance . 'km',
                'location' => ['lat' => $latitude, 'lon' => $longitude],
            ],
        );
    }
}
