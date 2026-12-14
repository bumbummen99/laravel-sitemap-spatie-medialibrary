<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary;

use Illuminate\Support\ServiceProvider;
use LogicException;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Support\DeferredMediaChanges;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Support\MediaOwners;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Support\SpatieMediaTracking;

class LaravelSitemapSpatieMedialibraryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-sitemap-spatie-medialibrary.php', 'laravel-sitemap-spatie-medialibrary');
        $this->app->singleton(LaravelSitemapSpatieMedialibrary::class);
        $this->app->scoped(DeferredMediaChanges::class);
    }

    public function boot(): void
    {
        if (config('laravel-sitemap.media_owner') !== null) {
            throw new LogicException('Move laravel-sitemap.media_owner to laravel-sitemap-spatie-medialibrary.media_owner.');
        }

        if (MediaOwners::fromConfiguration()->owners !== []) {
            $this->app->make(SpatieMediaTracking::class)->register();
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/laravel-sitemap-spatie-medialibrary.php' => config_path('laravel-sitemap-spatie-medialibrary.php'),
            ], ['laravel-sitemap-spatie-medialibrary', 'laravel-sitemap-spatie-medialibrary-config']);
        }
    }
}
