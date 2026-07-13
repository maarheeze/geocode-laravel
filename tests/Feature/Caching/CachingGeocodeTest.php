<?php

declare(strict_types=1);

namespace Tests\Feature\Caching;

use Maarheeze\Geocode\Coordinates;
use Maarheeze\Geocode\Geocode;
use Maarheeze\Geocode\Laravel\Caching\CachingGeocode;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;
use Tests\TestCase;

class CachingGeocodeTest extends TestCase
{
    public function testCachesHitAndReusesItOnTheNextLookup(): void
    {
        $coordinates = new Coordinates(51.4416, 5.3697);

        $inner = $this->createMock(Geocode::class);
        $inner->expects($this->once())
            ->method('getCoordinatesForAddress')
            ->with('Maarheeze')
            ->willReturn($coordinates);

        $caching = new CachingGeocode($inner);

        $first = $caching->getCoordinatesForAddress('Maarheeze');
        $second = $caching->getCoordinatesForAddress('Maarheeze');

        $this->assertInstanceOf(Coordinates::class, $first);
        $this->assertInstanceOf(Coordinates::class, $second);
        $this->assertSame(51.4416, $second->latitude);
        $this->assertSame(1, GeocodeCacheEntry::query()->count());
    }

    public function testNormalizesTheAddressSoCasingAndWhitespaceShareOneEntry(): void
    {
        $coordinates = new Coordinates(51.4416, 5.3697);

        $inner = $this->createMock(Geocode::class);
        $inner->expects($this->once())
            ->method('getCoordinatesForAddress')
            ->with('Eindhoven')
            ->willReturn($coordinates);

        $caching = new CachingGeocode($inner);

        $caching->getCoordinatesForAddress('Eindhoven');
        $second = $caching->getCoordinatesForAddress('  eindhoven  ');

        $this->assertInstanceOf(Coordinates::class, $second);
        $this->assertSame(1, GeocodeCacheEntry::query()->count());
    }

    public function testDoesNotCacheMisses(): void
    {
        $inner = $this->createMock(Geocode::class);
        $inner->expects($this->exactly(2))
            ->method('getCoordinatesForAddress')
            ->with('Nowhere')
            ->willReturn(null);

        $caching = new CachingGeocode($inner);

        $this->assertNull($caching->getCoordinatesForAddress('Nowhere'));
        $this->assertNull($caching->getCoordinatesForAddress('Nowhere'));
        $this->assertSame(0, GeocodeCacheEntry::query()->count());
    }
}
