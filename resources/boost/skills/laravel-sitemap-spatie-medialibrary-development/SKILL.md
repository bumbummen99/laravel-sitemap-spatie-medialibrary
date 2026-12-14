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
- publish only the resources you need using the tags listed in the README

## Rules, References, and Templates

Read before executing:

- no additional resource files for this skill

## Examples

- To customize the package configuration, run `php artisan vendor:publish --tag=laravel-sitemap-spatie-medialibrary-config` and edit `config/laravel-sitemap-spatie-medialibrary.php`.

## Anti-patterns

- do not document package internals here; keep the skill focused on adoption in Laravel apps
