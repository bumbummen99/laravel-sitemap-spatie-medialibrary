<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SkyRaptor\LaravelSitemapSpatieMedialibrary\LaravelSitemapSpatieMedialibrary
 */
class LaravelSitemapSpatieMedialibrary extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SkyRaptor\LaravelSitemapSpatieMedialibrary\LaravelSitemapSpatieMedialibrary::class;
    }
}
