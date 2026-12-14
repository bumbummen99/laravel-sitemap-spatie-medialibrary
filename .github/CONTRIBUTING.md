# Contribution Guide

Thank you for considering contributing to Laravel Sitemap Spatie Medialibrary! Please review the following guidelines before submitting a pull request.

For significant changes, please open an issue first so we can discuss the approach.

## Process

1. Fork the project
2. Create a new branch
3. Code, test, commit, and push
4. Open a pull request detailing your changes

## Guidelines

- Ensure the coding style passes by running `composer lint`.
- Send a coherent commit history, making sure each commit in your pull request is meaningful.
- You may need to [rebase](https://git-scm.com/book/en/v2/Git-Branching-Rebasing) to avoid merge conflicts.
- Please remember that we follow [SemVer](http://semver.org/).

## Setup

Clone your fork, then install the dev dependencies:

```bash
composer install
```

## Lint

Lint your code:

```bash
composer lint
```

## Tests

Run all tests:

```bash
composer test
```

The full suite includes PHPStan, Pint, type coverage, real Spatie uploads/conversions events,
transaction rollback, keyed routing, shared-media usage, and provider wiring.

## Server database tests

CI runs the same tests serially on MySQL 8.4 and PostgreSQL 17 in addition to the
PHP/Laravel/OS/dependency-stability matrix using SQLite.

```bash
DB_HOST=127.0.0.1 DB_PORT=3306 DB_DATABASE=sitemap_media_test DB_USERNAME=root DB_PASSWORD=password composer test:mysql
DB_HOST=127.0.0.1 DB_PORT=5432 DB_DATABASE=sitemap_media_test DB_USERNAME=postgres DB_PASSWORD=password composer test:pgsql
```

Use a disposable database: these commands drop all tables before each test.
Never point them at application or shared development data.

The Composer feature-branch dependency is temporary. Replace it with a compatible core release
constraint and remove the VCS repository entry after core is released.
