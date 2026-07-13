<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Maarheeze\Geocode\Laravel\LaravelServiceProvider;
use Tests\TestCase;
use Webmozart\Assert\Assert;

use function array_values;

class ServiceProviderTest extends TestCase
{
    public function testPublishesTheConfigFileUnderTheGeocodeConfigTag(): void
    {
        Assert::isInstanceOf($this->app, Application::class);

        $paths = ServiceProvider::pathsToPublish(LaravelServiceProvider::class, 'geocode-config');

        $this->assertContains($this->app->configPath('geocode.php'), array_values($paths));
    }
}
