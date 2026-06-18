<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel\Collections;

use Illuminate\Database\Eloquent\Collection;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;

/**
 * @extends Collection<int, GeocodeCacheEntry>
 */
class GeocodeCacheEntryCollection extends Collection
{
}
