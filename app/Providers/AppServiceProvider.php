<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\WordFinder;
use App\Services\AnagramFinder;
use App\Contracts\AnagramResponseFormatter;
use App\Formatters\DefaultAnagramJsonFormatter;
use App\Contracts\WordbaseSource;
use App\Contracts\WordbaseParser;
use App\Wordbase\LineStreamWordbaseParser;
use App\Wordbase\HttpWordbaseSource;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WordFinder::class, AnagramFinder::class);
        $this->app->bind(AnagramResponseFormatter::class, DefaultAnagramJsonFormatter::class);

        $this->app->bind(WordbaseSource::class, HttpWordbaseSource::class);
        $this->app->bind(WordbaseParser::class, LineStreamWordbaseParser::class);
    }

    public function boot(): void
    {
        //
    }
}
