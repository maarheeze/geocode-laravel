<?php

declare(strict_types=1);

namespace Tests\Feature;

use Maarheeze\Geocode\Coordinates;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;
use Tests\TestCase;

class CoordinatesCastTest extends TestCase
{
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
