<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary;

use Illuminate\Database\Eloquent\Model;
use SkyRaptor\LaravelSitemap\Services\SitemapDependencies;
use SkyRaptor\LaravelSitemapSpatieMedialibrary\Support\MediaOwners;

class LaravelSitemapSpatieMedialibrary
{
    public function __construct(private readonly SitemapDependencies $dependencies) {}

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
        $this->dependencies->recordRelatedChanges($owner, $keys);
    }
}
