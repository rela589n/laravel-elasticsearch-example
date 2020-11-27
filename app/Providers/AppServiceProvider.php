<?php

namespace App\Providers;

use App\Repositories\Articles\ArticlesRepository;
use App\Repositories\Articles\ElasticsearchArticlesRepository;
use App\Repositories\Articles\EloquentArticlesRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            ArticlesRepository::class,
            function (): ArticlesRepository {
                return $this->app->make(ElasticsearchArticlesRepository::class);
            }
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
