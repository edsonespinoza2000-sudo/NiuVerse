<?php

namespace App\Providers;

use App\Models\PostImage;
use App\Observers\PostImageObserver;
use App\Support\CloudinaryUploader;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CloudinaryUploader::class);
    }

    public function boot(): void
    {
        PostImage::observe(PostImageObserver::class);
        Paginator::useTailwind();
    }
}