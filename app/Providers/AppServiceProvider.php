<?php

namespace App\Providers;

use App\Exceptions\ToolNestsApiException;
use App\Services\ToolNestsBlogClient;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $meta = [
                'languages' => [],
                'categories' => [],
                'default_language' => 'en',
            ];

            try {
                $meta = array_merge($meta, app(ToolNestsBlogClient::class)->meta());
            } catch (ToolNestsApiException) {
                // Layout still renders if the API is down.
            }

            $view->with('catalog', $meta);
            $view->with('currentLang', session('blog_lang', config('toolnests.default_language')));
        });
    }
}
