<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary\Tests\Feature;

use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use LogicException;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\ChangeStrategies\MediaChanges;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Facades\LaravelSitemapSpatieMedialibrary;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\LaravelSitemapSpatieMedialibraryServiceProvider;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Support\MediaOwners;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Support\SpatieMediaTracking;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Tests\Fixtures\MediaPost;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Tests\TestCase;
use stdClass;

class ProviderIntegrationTest extends TestCase
{
    public function test_config_is_merged_and_the_only_publishable_resource_is_the_config(): void
    {
        $this->assertSame(['media_owner' => null], config('laravel-sitemap-spatie-medialibrary'));
        $paths = ServiceProvider::pathsToPublish(LaravelSitemapSpatieMedialibraryServiceProvider::class);
        $this->assertCount(1, $paths);
        $source = array_key_first($paths);
        $this->assertFileExists($source);
        $this->assertSame(config('laravel-sitemap-spatie-medialibrary'), require $source);
        $this->assertSame(config_path('laravel-sitemap-spatie-medialibrary.php'), $paths[$source]);
    }

    public function test_owners_lists_the_configured_media_owners(): void
    {
        $this->assertSame([], LaravelSitemapSpatieMedialibrary::owners());

        config(['laravel-sitemap-spatie-medialibrary.media_owner' => [MediaPost::class, MediaPost::class]]);

        $this->assertSame([MediaPost::class], LaravelSitemapSpatieMedialibrary::owners());
    }

    public function test_invalid_owner_and_media_model_configuration_fail_explicitly(): void
    {
        config(['laravel-sitemap-spatie-medialibrary.media_owner' => stdClass::class]);
        expect(fn () => MediaOwners::fromConfiguration())
            ->toThrow(LogicException::class, 'every owner must be an Eloquent model class.');

        config(['laravel-sitemap-spatie-medialibrary.media_owner' => [MediaPost::class, MediaPost::class]]);
        $this->assertSame([MediaPost::class], MediaOwners::fromConfiguration()->owners);
        config(['media-library.media_model' => stdClass::class]);
        expect(fn () => app(SpatieMediaTracking::class)->register())
            ->toThrow(LogicException::class, 'requires Spatie Media Library');
    }

    public function test_media_strategies_reject_non_model_owners(): void
    {
        expect(fn () => new MediaChanges(stdClass::class))
            ->toThrow(InvalidArgumentException::class, 'must be an Eloquent model class.');
    }
}
