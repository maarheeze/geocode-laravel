<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel\Caching;

use Maarheeze\Geocode\Coordinates;
use Maarheeze\Geocode\Exceptions\GeocodingFailed;
use Maarheeze\Geocode\Geocode;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;

use function mb_strtolower;
use function trim;

readonly class CachingGeocode implements Geocode
{
    public function __construct(
        private Geocode $geocode,
    ) {
    }

    /**
     * @throws GeocodingFailed
     */
    public function getCoordinatesForAddress(string $address): ?Coordinates
    {
        $key = $this->normalize($address);

        $entry = GeocodeCacheEntry::query()
            ->where('address', $key)
            ->first();

        if ($entry instanceof GeocodeCacheEntry) {
            return $entry->coordinates;
        }

        $coordinates = $this->geocode->getCoordinatesForAddress($address);

        if ($coordinates instanceof Coordinates) {
            $entry = new GeocodeCacheEntry();
            $entry->address = $key;
            $entry->coordinates = $coordinates;
            $entry->save();
        }

        return $coordinates;
    }

    private function normalize(string $address): string
    {
        return mb_strtolower(trim($address));
    }
}
