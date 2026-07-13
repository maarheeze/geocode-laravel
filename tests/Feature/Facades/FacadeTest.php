<?php

declare(strict_types=1);

namespace Tests\Feature\Facades;

use Illuminate\Foundation\Application;
use Maarheeze\Geocode\Coordinates;
use Maarheeze\Geocode\Geocode as GeocodeContract;
use Maarheeze\Geocode\Laravel\Facades\Geocode;
use Tests\TestCase;
use Webmozart\Assert\Assert;

class FacadeTest extends TestCase
{
    public function testProxiesToTheBoundContract(): void
    {
        Assert::isInstanceOf($this->app, Application::class);

        $coordinates = new Coordinates(51.4416, 5.3697);

        $inner = $this->createMock(GeocodeContract::class);
        $inner->expects($this->once())
            ->method('getCoordinatesForAddress')
            ->with('Maarheeze')
            ->willReturn($coordinates);

        $this->app->instance(GeocodeContract::class, $inner);

        $this->assertSame($coordinates, Geocode::getCoordinatesForAddress('Maarheeze'));
    }
}
