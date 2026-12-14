<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\LaravelSitemapSpatieMedialibraryServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelSitemapSpatieMedialibraryServiceProvider::class,
        ];
    }
}
