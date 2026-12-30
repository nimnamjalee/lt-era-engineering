<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\WebsiteSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {

            // Admin pages are excluded
            if (str_starts_with($view->getName(), 'admin.')) {
                return;
            }

            // Share website settings with all public views
            $view->with('settings', WebsiteSetting::first());

        });
    }
}
