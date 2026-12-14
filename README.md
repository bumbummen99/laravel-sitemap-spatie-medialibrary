# Laravel Sitemap Spatie Media Library

Spatie Media Library change tracking for `skyraptor/laravel-sitemap`.
Requires PHP 8.3+, Laravel 12/13 and Spatie Media Library 11.21+.

## Installation

```bash
composer require skyraptor/laravel-sitemap-spatie-medialibrary
php artisan vendor:publish --tag=laravel-sitemap-spatie-medialibrary-config
```

The provider is auto-discovered. This package adds no migrations, routes, views or commands.
Install and migrate Laravel Sitemap and Spatie Media Library according to their own guides.

During extraction development this package requires core's `dev-feat/spatie-settings-companion`
branch. Applications must configure the core VCS repository in their own root Composer manifest
if that branch is not available on Packagist; dependency repositories are not inherited:

```json
{
    "repositories": [
        {"type": "vcs", "url": "https://github.com/bumbummen99/laravel-sitemap"}
    ],
    "require": {
        "skyraptor/laravel-sitemap": "dev-feat/spatie-settings-companion"
    }
}
```

## Track owners

Set `media_owner` in `config/laravel-sitemap-spatie-medialibrary.php` to the model owning
the media, a list of owner models, or `null` to disable automatic tracking:

```php
return [
    'media_owner' => [App\Models\Post::class, App\Models\Project::class],
];
```

Entries using core's `EloquentModelChanges([Post::class])` with the `updated` event
re-render only the affected owner's URLs. The companion listens to media creates,
updates, deletes, added files, completed conversions, responsive images, and owner updates
and deletions. Moving media refreshes both old and new owners. Morph-map aliases and custom
Spatie media models are supported.

Committed keys are deduplicated using Laravel's deferred callbacks at the end of the request,
Artisan command or queue attempt. Rolled-back changes are not recorded. This is best-effort
post-commit tracking, not an atomic outbox: process failure before deferred work runs can lose
a notification, and recovery cannot reconstruct changes never recorded. Sitemap tables and
generation use Laravel's default database connection; filesystem writes are not transactional.

Set `relatedUpdates: false` on an entry's `EloquentModelChanges` when it does not display
related data such as body images. Ordinary model saves still apply.

## Gallery pages

Use the companion strategy on entries with a stable `modificationPage()`:

```php
use App\Models\Post;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\ChangeStrategies\MediaChanges;

public function changeStrategies(): array
{
    return [
        new MediaChanges(Post::class, usesAny: fn (array $keys): bool => Post::query()
            ->whereKey($keys)->where('featured', true)->exists()),
    ];
}
```

Omit `usesAny` to refresh on every media/owner change of that class.

## Records embedding shared media

Implement core's `SkyRaptor\LaravelSitemap\Contracts\RelatedModelUsageIndex`.
`recordsShowing(string $owner, array $keys): array` returns
`[Post::class => [$postKey, ...]]` for records showing files of the changed owners.
Register the implementation in your service provider:

```php
$this->app->tag([PostMediaIndex::class], \SkyRaptor\LaravelSitemap\Contracts\RelatedModelUsageIndex::class);
```

Those records are treated as updated, respecting `relatedUpdates: false`.
Without an index, no usage lookup runs. Owner edits and deletions also refresh records
and pages showing their media, without recording the owner's ordinary save twice.
Filament Media Library integrations must target this companion and these generic core APIs;
older integrations using core's removed media classes require migration.

## Manual notifications

Bulk/muted operations and external file changes require explicit notifications:

```php
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Facades\LaravelSitemapSpatieMedialibrary as SitemapMedia;

SitemapMedia::ownerMediaChanged(Post::class, [$postId]);
SitemapMedia::mediaChanged($postId); // Requires exactly one configured owner.
```

These calls route changes immediately. After a transactional media write, call them only
after commit, or register them with the connection's `afterCommit()` callback.
Core also provides `LaravelSitemap::relatedChanged($ownerClass, $keys)` for non-Spatie sources.

## Migration from core

- Move `laravel-sitemap.media_owner` to `laravel-sitemap-spatie-medialibrary.media_owner`.
- Import `MediaChanges` from this package.
- Replace core's `MediaUsageIndex` imports and tags with `RelatedModelUsageIndex`.
- Rename `EloquentModelChanges(mediaUpdates: false)` to `relatedUpdates: false`.
- Move `mediaChanged()`/`ownerMediaChanged()` calls from core's facade to the companion facade.

## Contributing

See [the contributor guide](.github/CONTRIBUTING.md) for SQLite, MySQL and PostgreSQL tests.

## License

Licensed under [AGPL-3.0-only](LICENSE.md) with a
[Library Integration Exception](COPYING.EXCEPTION). The exception permits independently
written applications to use the package under their own license, including proprietary terms;
the package and its covered modifications remain subject to the AGPL.
