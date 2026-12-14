<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary;

use Illuminate\Support\ServiceProvider;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Console\Commands\LaravelSitemapSpatieMedialibraryCommand;

class LaravelSitemapSpatieMedialibraryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-sitemap-spatie-medialibrary.php', 'laravel-sitemap-spatie-medialibrary');

        $this->app->singleton(LaravelSitemapSpatieMedialibrary::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/laravel-sitemap-spatie-medialibrary.php');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'laravel-sitemap-spatie-medialibrary');

        $this->loadTranslationsFrom(__DIR__.'/../lang', 'laravel-sitemap-spatie-medialibrary');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/laravel-sitemap-spatie-medialibrary.php' => config_path('laravel-sitemap-spatie-medialibrary.php'),
        ], ['laravel-sitemap-spatie-medialibrary', 'laravel-sitemap-spatie-medialibrary-config']);

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/laravel-sitemap-spatie-medialibrary'),
        ], ['laravel-sitemap-spatie-medialibrary', 'laravel-sitemap-spatie-medialibrary-views']);

        $this->publishes([
            __DIR__.'/../lang' => $this->app->langPath('vendor/laravel-sitemap-spatie-medialibrary'),
        ], ['laravel-sitemap-spatie-medialibrary', 'laravel-sitemap-spatie-medialibrary-lang']);

        $this->publishes([
            __DIR__.'/../public' => public_path('vendor/laravel-sitemap-spatie-medialibrary'),
        ], ['laravel-sitemap-spatie-medialibrary', 'laravel-sitemap-spatie-medialibrary-assets']);

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], ['laravel-sitemap-spatie-medialibrary', 'laravel-sitemap-spatie-medialibrary-migrations']);

        $this->commands([
            LaravelSitemapSpatieMedialibraryCommand::class,
        ]);
    }
}
