<?php

declare(strict_types=1);

namespace Tests\Feature\Collections;

use Maarheeze\Geocode\Laravel\Collections\GeocodeCacheEntryCollection;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;
use Tests\TestCase;

class GeocodeCacheEntryCollectionTest extends TestCase
{
    public function testModelQueriesReturnTheCustomCollection(): void
    {
        GeocodeCacheEntry::factory()
            ->count(2)
            ->create();

        $entries = GeocodeCacheEntry::query()->get();

        $this->assertInstanceOf(GeocodeCacheEntryCollection::class, $entries);
    }
}
