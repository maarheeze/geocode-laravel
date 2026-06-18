<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;

/**
 * @extends Factory<GeocodeCacheEntry>
 */
class GeocodeCacheEntryFactory extends Factory
{
    /** @var class-string<GeocodeCacheEntry> */
    protected $model = GeocodeCacheEntry::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'address' => $this->faker->address(),
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
        ];
    }
}
