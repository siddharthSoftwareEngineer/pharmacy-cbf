<?php

namespace App\Providers;

use App\Services\SiteDataService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SiteDataService::class);
    }

    public function boot(): void
    {
        //
    }
}
