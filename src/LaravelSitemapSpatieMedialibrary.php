<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary;

use Illuminate\Database\Eloquent\Model;
use SkyRaptor\LaravelSitemap\Services\LaravelSitemap;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Support\MediaOwners;

class LaravelSitemapSpatieMedialibrary
{
    public function __construct(private readonly LaravelSitemap $sitemap) {}

    /** @return list<class-string<Model>> The configured media owner models. */
    public function owners(): array
    {
        return MediaOwners::fromConfiguration()->owners;
    }

    public function mediaChanged(int|string $key): void
    {
        $this->ownerMediaChanged(MediaOwners::fromConfiguration()->single(), [$key]);
    }

    /**
     * @param  class-string<Model>  $owner
     * @param  list<int|string>  $keys
     */
    public function ownerMediaChanged(string $owner, array $keys): void
    {
        $this->sitemap->relatedChanged($owner, $keys);
    }
}
