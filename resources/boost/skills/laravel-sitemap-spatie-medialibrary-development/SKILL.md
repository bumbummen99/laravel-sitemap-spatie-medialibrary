---
name: laravel-sitemap-spatie-medialibrary-development
description: >
  Configure and apply the Laravel Sitemap Spatie Medialibrary package in Laravel applications.
license: MIT
metadata:
  author: Patrick Henninger
---

# Laravel Sitemap Spatie Medialibrary

Use this skill when a Laravel application needs to integrate the Laravel Sitemap Spatie Medialibrary package.

## Primary Goal

- apply the `skyraptor/laravel-sitemap-spatie-medialibrary` package's public API in the smallest correct way

## Workflow

### 1. Inspect the Laravel app context

- confirm the app is a Laravel project
- inspect the target code paths where the package should be applied

### 2. Apply the package's public API

- install with `composer require skyraptor/laravel-sitemap-spatie-medialibrary`
- install/migrate core Laravel Sitemap and Spatie Media Library as documented by those packages
- publish config using `laravel-sitemap-spatie-medialibrary-config`; this is the only resource tag (also grouped under `laravel-sitemap-spatie-medialibrary`)
- set `laravel-sitemap-spatie-medialibrary.media_owner` to the media owner model, list of owner models, or `null` to disable tracking
- entries track owners with core's `EloquentModelChanges`; media events refresh only affected owner URLs unless `relatedUpdates: false`
- gallery pages return `SkyRaptor\LaravelSitemapSpatieMedialibrary\ChangeStrategies\MediaChanges(Owner::class)` from `changeStrategies()`, optionally with `usesAny: fn (array $keys): bool`; they require `modificationPage()`
- for records embedding shared files, implement and tag core's `SkyRaptor\LaravelSitemap\Contracts\RelatedModelUsageIndex`; `recordsShowing($owner, $keys)` returns `[Record::class => [$recordKey, ...]]`
- manual notifications use `SkyRaptor\LaravelSitemapSpatieMedialibrary\Facades\LaravelSitemapSpatieMedialibrary::ownerMediaChanged($ownerClass, $keys)` or `mediaChanged($key)` with exactly one configured owner
- automatic events are deduplicated and deferred until after commit; rolled-back events are ignored, but filesystem operations and sitemap notifications are not atomic

## Rules, References, and Templates

Read before executing:

- README.md: owner configuration, gallery strategies, usage-index and manual notification examples
- upgrading from core: move `media_owner` to the companion config; replace `MediaUsageIndex` with `RelatedModelUsageIndex`, rename `mediaUpdates:` to `relatedUpdates:`, and move media facade calls to the companion

## Examples

- To customize the package configuration, run `php artisan vendor:publish --tag=laravel-sitemap-spatie-medialibrary-config` and edit `config/laravel-sitemap-spatie-medialibrary.php`.

## Anti-patterns

- do not document package internals here; keep the skill focused on adoption in Laravel apps
- do not assume recovery discovers unrecorded file changes or that storage and database writes are atomic
- do not use old Filament companions targeting core's removed media APIs
