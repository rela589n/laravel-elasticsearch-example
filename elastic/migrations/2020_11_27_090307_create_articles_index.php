<?php
declare(strict_types=1);

use ElasticAdapter\Indices\Mapping;
use ElasticAdapter\Indices\Settings;
use ElasticMigrations\Facades\Index;
use ElasticMigrations\MigrationInterface;

final class CreateArticlesIndex implements MigrationInterface
{
    /**
     * Run the migration.
     */
    public function up(): void
    {
        Index::create('articles', function (Mapping $mapping, Settings $settings) {
            $mapping->keyword('id');
            $mapping->text('title');
            $mapping->text('body');
            $mapping->geoPoint('location');
        });
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        Index::drop('articles');
    }
}
