<?php

declare(strict_types=1);

namespace Tests\Feature\Model;

use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;
use Tests\TestCase;

class GeocodeCacheEntryTest extends TestCase
{
    public function testResolvesTheTableFromConfig(): void
    {
        $entry = new GeocodeCacheEntry();

        $this->assertSame('geocode_cache', $entry->getTable());
    }
}
