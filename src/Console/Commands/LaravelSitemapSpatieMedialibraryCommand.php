<?php

declare(strict_types=1);

namespace SkyRaptor\LaravelSitemapSpatieMedialibrary\Console\Commands;

use Illuminate\Console\Command;

class LaravelSitemapSpatieMedialibraryCommand extends Command
{
    /**
     * The command signature.
     */
    protected $signature = 'laravel-sitemap-spatie-medialibrary:placeholder';

    /**
     * The command description.
     */
    protected $description = 'Placeholder Artisan command shipped by the package laravel-sitemap-spatie-medialibrary.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('LaravelSitemapSpatieMedialibrary placeholder command executed.');

        return self::SUCCESS;
    }
}
