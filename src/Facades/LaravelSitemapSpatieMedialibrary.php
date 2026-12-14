<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static list<class-string<\Illuminate\Database\Eloquent\Model>> owners()
 * @method static void mediaChanged(int|string $key)
 * @method static void ownerMediaChanged(class-string<\Illuminate\Database\Eloquent\Model> $owner, list<int|string> $keys)
 *
 * @see \SkyRaptor\LaravelSitemapSpatieMedialibrary\LaravelSitemapSpatieMedialibrary
 */
class LaravelSitemapSpatieMedialibrary extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SkyRaptor\LaravelSitemapSpatieMedialibrary\LaravelSitemapSpatieMedialibrary::class;
    }
}
