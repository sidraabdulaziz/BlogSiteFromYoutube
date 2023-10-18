<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $setting = \App\Models\Setting::first();
        Paginator::useBootstrapFive();
        View::share('recent_posts', \App\Models\Post::orderBy('id', 'desc')->limit($setting->recent_limit)->get());
        View::share('popular_posts', \App\Models\Post::orderBy('views', 'desc')->limit($setting->popular_limit)->get());
    }
}
