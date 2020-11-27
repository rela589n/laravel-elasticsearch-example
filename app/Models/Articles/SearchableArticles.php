<?php

declare(strict_types=1);

namespace App\Models\Articles;

use ElasticScoutDriverPlus\CustomSearch;
use Laravel\Scout\Searchable;

/** @mixin Article&Searchable&CustomSearch */
trait SearchableArticles
{
    use Searchable;
    use CustomSearch;

    public function toSearchableArray(): array
    {
        return [
            'tags' => $this->tags,
            'title' => $this->title,
            'body' => $this->body,
            'location' => [
                'lat' => $this->location_latitude,
                'lon' => $this->location_longitude,
            ],
        ];
    }

    public function searchableAs(): string
    {
        return 'articles';
    }
}
