<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Application;
use Maarheeze\Geocode\Drivers\Pdok\PdokGeocode;
use Maarheeze\Geocode\Geocode;
use Maarheeze\Geocode\InvalidGeocodeDriver;
use Maarheeze\Geocode\Laravel\GeocodeManager;
use Tests\TestCase;
use Webmozart\Assert\Assert;

class GeocodeManagerTest extends TestCase
{
    public function testThrowsForUnknownDriver(): void
    {
        Assert::isInstanceOf($this->app, Application::class);

        $manager = $this->app->make(GeocodeManager::class);
        Assert::isInstanceOf($manager, GeocodeManager::class);

        $this->expectException(InvalidGeocodeDriver::class);

        $manager->driver('unknown');
    }

    public function testUsesCustomCreatorWhenRegistered(): void
    {
        Assert::isInstanceOf($this->app, Application::class);

        $manager = $this->app->make(GeocodeManager::class);
        Assert::isInstanceOf($manager, GeocodeManager::class);

        $manager->extend('custom', function (): Geocode {
            $geocode = $this->driver('pdok');

            Assert::isInstanceOf($geocode, Geocode::class);

            return $geocode;
        });

        $this->assertInstanceOf(PdokGeocode::class, $manager->driver('custom'));
    }
}
