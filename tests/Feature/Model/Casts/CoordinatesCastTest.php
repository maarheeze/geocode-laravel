<?php

declare(strict_types=1);

namespace Tests\Feature\Model\Casts;

use Maarheeze\Geocode\Coordinates;
use Maarheeze\Geocode\Laravel\Model\Casts\CoordinatesCast;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;
use Tests\TestCase;

class CoordinatesCastTest extends TestCase
{
    public function testBuildsCoordinatesFromAttributes(): void
    {
        $cast = new CoordinatesCast();
        $model = new GeocodeCacheEntry();

        $result = $cast->get($model, 'coordinates', null, ['latitude' => 51.4416, 'longitude' => 5.3697]);

        $this->assertInstanceOf(Coordinates::class, $result);
        $this->assertSame(51.4416, $result->latitude);
        $this->assertSame(5.3697, $result->longitude);
    }

    public function testHonorsCustomColumnNames(): void
    {
        $cast = new CoordinatesCast('lat', 'lng');
        $model = new GeocodeCacheEntry();

        $stored = $cast->set($model, 'coordinates', new Coordinates(51.4416, 5.3697), []);

        $this->assertSame(['lat' => 51.4416, 'lng' => 5.3697], $stored);

        $result = $cast->get($model, 'coordinates', null, $stored);

        $this->assertInstanceOf(Coordinates::class, $result);
        $this->assertSame(51.4416, $result->latitude);
        $this->assertSame(5.3697, $result->longitude);
    }

    public function testReturnsNullWhenLatitudeColumnMissing(): void
    {
        $cast = new CoordinatesCast();
        $model = new GeocodeCacheEntry();

        $result = $cast->get($model, 'coordinates', null, ['longitude' => 5.3697]);

        $this->assertNull($result);
    }

    public function testReturnsNullWhenLongitudeColumnMissing(): void
    {
        $cast = new CoordinatesCast();
        $model = new GeocodeCacheEntry();

        $result = $cast->get($model, 'coordinates', null, ['latitude' => 51.4416]);

        $this->assertNull($result);
    }

    public function testReturnsNullWhenValueIsNull(): void
    {
        $cast = new CoordinatesCast();
        $model = new GeocodeCacheEntry();

        $result = $cast->get($model, 'coordinates', null, ['latitude' => null, 'longitude' => 5.3697]);

        $this->assertNull($result);
    }

    public function testRoundTripsCoordinatesThroughTheModel(): void
    {
        $coordinates = new Coordinates(51.4416, 5.3697);

        $entry = new GeocodeCacheEntry();
        $entry->address = 'Maarheeze';
        $entry->coordinates = $coordinates;
        $entry->save();

        $fresh = GeocodeCacheEntry::query()->findOrFail($entry->id);

        $this->assertSame(51.4416, $fresh->latitude);
        $this->assertSame(5.3697, $fresh->longitude);
        $this->assertInstanceOf(Coordinates::class, $fresh->coordinates);
        $this->assertSame(51.4416, $fresh->coordinates->latitude);
        $this->assertSame(5.3697, $fresh->coordinates->longitude);
    }
}
