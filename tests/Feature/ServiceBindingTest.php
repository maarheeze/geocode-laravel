<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Foundation\Application;
use Maarheeze\Geocode\Drivers\Google\GoogleGeocode;
use Maarheeze\Geocode\Drivers\Pdok\PdokGeocode;
use Maarheeze\Geocode\Geocode;
use Maarheeze\Geocode\Laravel\Caching\CachingGeocode;
use Tests\TestCase;
use Webmozart\Assert\Assert;

class ServiceBindingTest extends TestCase
{
    public function testResolvesCachingGeocodeWhenCacheEnabled(): void
    {
        Assert::isInstanceOf($this->app, Application::class);

        $config = $this->app->make(Repository::class);
        $config->set('geocode.driver', 'google');
        $config->set('geocode.drivers.google.apiKey', 'test-key');
        $config->set('geocode.cache.enabled', true);

        $geocode = $this->app->make(Geocode::class);

        $this->assertInstanceOf(CachingGeocode::class, $geocode);
    }

    public function testResolvesPdokGeocodeForPdokDriver(): void
    {
        Assert::isInstanceOf($this->app, Application::class);

        $config = $this->app->make(Repository::class);
        $config->set('geocode.driver', 'pdok');
        $config->set('geocode.cache.enabled', false);

        $geocode = $this->app->make(Geocode::class);

        $this->assertInstanceOf(PdokGeocode::class, $geocode);
    }

    public function testResolvesPlainGeocodeWhenCacheDisabled(): void
    {
        Assert::isInstanceOf($this->app, Application::class);

        $config = $this->app->make(Repository::class);
        $config->set('geocode.driver', 'google');
        $config->set('geocode.drivers.google.apiKey', 'test-key');
        $config->set('geocode.cache.enabled', false);

        $geocode = $this->app->make(Geocode::class);

        $this->assertInstanceOf(GoogleGeocode::class, $geocode);
    }
}
