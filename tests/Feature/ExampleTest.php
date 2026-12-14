<?php

declare(strict_types=1);

use SkyRaptor\LaravelSitemapSpatieMedialibrary\LaravelSitemapSpatieMedialibrary;

it('resolves the singleton', function () {
    expect(app(LaravelSitemapSpatieMedialibrary::class))->toBeInstanceOf(LaravelSitemapSpatieMedialibrary::class);
});

it('returns the same instance from the container', function () {
    expect(app(LaravelSitemapSpatieMedialibrary::class))->toBe(app(LaravelSitemapSpatieMedialibrary::class));
});

it('merges the package config', function () {
    expect(config('laravel-sitemap-spatie-medialibrary.placeholder'))->toBe('default');
});

it('loads the package translations', function () {
    expect(trans('laravel-sitemap-spatie-medialibrary::messages.placeholder'))->toBe('LaravelSitemapSpatieMedialibrary placeholder translation.');
});

it('loads the package views', function () {
    expect(view()->exists('laravel-sitemap-spatie-medialibrary::placeholder'))->toBeTrue();
});

it('registers the artisan command', function () {
    $this->artisan('laravel-sitemap-spatie-medialibrary:placeholder')
        ->expectsOutputToContain('LaravelSitemapSpatieMedialibrary placeholder command executed.')
        ->assertSuccessful();
});
