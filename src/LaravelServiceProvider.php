<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Maarheeze\Geocode\Geocode;
use Maarheeze\Geocode\GeocodeFactory;
use Maarheeze\Geocode\Laravel\Caching\CachingGeocode;
use Webmozart\Assert\Assert;

class LaravelServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $config = $this->app->make(Repository::class);

        if ($config->get('geocode.cache.enabled') === true) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }

        $this->publishes([
            __DIR__ . '/../config/geocode.php' => $this->app->configPath('geocode.php'),
        ], 'geocode-config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/geocode.php', 'geocode');

        $this->app->singleton(Geocode::class, static function (Application $app): Geocode {
            $config = $app->make(Repository::class);

            $apiKey = $config->get('geocode.api_key');
            Assert::string($apiKey);

            $geocode = GeocodeFactory::create($apiKey);

            if ($config->get('geocode.cache.enabled') === true) {
                return new CachingGeocode($geocode);
            }

            return $geocode;
        });
    }
}
