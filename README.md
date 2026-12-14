<div align="center">
    <h1>Laravel Sitemap Spatie Media Library</h1>
</div>

<p align="center">
    <a href="https://packagist.org/packages/skyraptor/laravel-sitemap-spatie-medialibrary"><img src="https://img.shields.io/packagist/v/skyraptor/laravel-sitemap-spatie-medialibrary.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/skyraptor/laravel-sitemap-spatie-medialibrary"><img src="https://img.shields.io/packagist/php-v/skyraptor/laravel-sitemap-spatie-medialibrary.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://packagist.org/packages/skyraptor/laravel-sitemap-spatie-medialibrary"><img src="https://badge.laravel.cloud/badge/skyraptor/laravel-sitemap-spatie-medialibrary?style=flat" alt="Laravel versions"></a>
    <a href="https://github.com/bumbummen99/laravel-sitemap-spatie-medialibrary/actions"><img src="https://img.shields.io/github/actions/workflow/status/bumbummen99/laravel-sitemap-spatie-medialibrary/tests.yml?branch=master&label=Tests&style=flat-square" alt="GitHub Workflow Status (master)"></a>
    <a href="https://packagist.org/packages/skyraptor/laravel-sitemap-spatie-medialibrary"><img src="https://img.shields.io/packagist/dt/skyraptor/laravel-sitemap-spatie-medialibrary.svg?style=flat-square" alt="Total Downloads"></a>
</p>

Connects [Spatie Media Library](https://github.com/spatie/laravel-medialibrary) to [Laravel Sitemap](https://github.com/bumbummen99/laravel-sitemap), so sitemap entries stay up to date when their media changes.

## Installation

Once a release is available on Packagist, you can install the package via Composer:

```bash
composer require skyraptor/laravel-sitemap-spatie-medialibrary
```

<details>
<summary>Installing the development branch</summary>

```bash
composer config repositories.laravel-sitemap-spatie-medialibrary vcs https://github.com/bumbummen99/laravel-sitemap-spatie-medialibrary
composer require skyraptor/laravel-sitemap-spatie-medialibrary:dev-master \
    skyraptor/laravel-sitemap:dev-feat/spatie-settings-companion
```

</details>

The package requires PHP 8.3+, Laravel 12 or 13, and Spatie Media Library 11.21 or newer in the 11.x series. Composer auto-discovers the service provider. Follow the Laravel Sitemap and Spatie Media Library setup guides for their database tables; this companion has no migrations of its own.

### Publishing the Configuration File

```bash
php artisan vendor:publish --tag="laravel-sitemap-spatie-medialibrary-config"
```

## Usage

### Tracking Media Owners

Set `media_owner` in `config/laravel-sitemap-spatie-medialibrary.php` to the model class that owns the media or a list of owner classes. Leave it `null` to disable automatic tracking.

```php
return [
    'media_owner' => App\Models\Post::class,
];
```

On keyed entries using Laravel Sitemap's `EloquentModelChanges([Post::class])`, media changes count as updates to the affected posts. Set `relatedUpdates: false` to ignore media changes without disabling ordinary model events.

Automatic notifications run after commit and are deferred, so rolled-back changes are ignored. Media writes and sitemap notifications are not atomic.

### Refreshing a Whole Entry

To refresh a gallery or another whole entry when its media changes, give the entry a stable `modificationPage()` and use `MediaChanges`:

```php
use App\Models\Post;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\ChangeStrategies\MediaChanges;

public function changeStrategies(): array
{
    return [new MediaChanges(Post::class)];
}
```

Pass a `usesAny` callback to limit refreshes to changes involving the owner keys the entry uses.

### Tracking Shared Media

If other model records display an owner's media, implement Laravel Sitemap's `RelatedModelUsageIndex`. Return the affected record keys grouped by model class from `recordsShowing($owner, $keys)`, and tag the implementation in your service provider:

```php
use SkyRaptor\LaravelSitemap\Contracts\RelatedModelUsageIndex;

$this->app->tag([PostMediaIndex::class], RelatedModelUsageIndex::class);
```

### Manual Notifications

For changes that bypass model events, notify the companion explicitly after the write commits:

```php
use App\Models\Post;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Facades\LaravelSitemapSpatieMedialibrary as SitemapMedia;

SitemapMedia::ownerMediaChanged(Post::class, [$postId]);
```

When exactly one owner class is configured, `SitemapMedia::mediaChanged($postId)` is shorthand for notifying that owner. `SitemapMedia::owners()` lists the configured owner classes, e.g. for integrations that build on them.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Thank you for considering contributing to Laravel Sitemap Spatie Media Library! Please review our [contributing guide](.github/CONTRIBUTING.md) to get started.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Patrick Henninger](https://github.com/skyraptor)
- [All Contributors](../../contributors)

## License

Laravel Sitemap Spatie Media Library is licensed under [AGPL-3.0-only](LICENSE.md) with a
[Library Integration Exception](COPYING.EXCEPTION). The exception permits
independently written applications to use the package under their own license,
including proprietary terms; the package and its covered modifications remain
subject to the AGPL.
