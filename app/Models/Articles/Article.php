<?php

namespace App\Models\Articles;

use ElasticScoutDriverPlus\Builders\SearchRequestBuilder;
use Eloquent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Models\Articles\Article
 *
 * @property int $id
 * @property string $title
 * @property string $body
 * @property array $tags
 * @property float $location_latitude
 * @property float $location_longitude
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method ArticleEloquentBuilder|Article newModelQuery()
 * @method ArticleEloquentBuilder|Article newQuery()
 * @method ArticleEloquentBuilder|Article query()
 * @method ArticleEloquentBuilder|Article whereBody($value)
 * @method ArticleEloquentBuilder|Article whereCreatedAt($value)
 * @method ArticleEloquentBuilder|Article whereId($value)
 * @method ArticleEloquentBuilder|Article whereLocationLatitude($value)
 * @method ArticleEloquentBuilder|Article whereLocationLongitude($value)
 * @method ArticleEloquentBuilder|Article whereTags($value)
 * @method ArticleEloquentBuilder|Article whereTitle($value)
 * @method ArticleEloquentBuilder|Article whereUpdatedAt($value)
 * @mixin Eloquent&ArticleEloquentBuilder
 */
final class Article extends Model
{
    use HasFactory;
    use SearchableArticles;

    protected $casts = [
        'tags' => 'array',
    ];

    public function nearestNeighborsWithin(float $distance): SearchRequestBuilder
    {
        return $this->newModelQuery()->nearestTo(
            $this->location_latitude,
            $this->location_longitude,
            $distance,
        );
    }

    public function newEloquentBuilder($query)
    {
        return new ArticleEloquentBuilder($query);
    }
}
