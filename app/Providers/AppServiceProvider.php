<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (env('APP_SECURE')) {
            URL::forceScheme('https');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(255);

        URL::macro('routeWithHost', function ($name, $parameters = [], $host = null) {
            if ($host) {
                // Remove leading and trailing slashes if present
                $host = trim($host, '/');

                $originalUrl = route($name, $parameters);
                $parsedUrl = parse_url($originalUrl);
                $parsedUrl['host'] = $host;

                return $parsedUrl['host']
                    . $parsedUrl['path']
                    . (isset($parsedUrl['query']) ? "?{$parsedUrl['query']}" : '');
            } else {
                return route($name, $parameters);
            }
        });
    }
}
