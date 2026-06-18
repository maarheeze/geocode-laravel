<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel\Model\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Maarheeze\Geocode\Coordinates;
use Webmozart\Assert\Assert;

use function array_key_exists;

/**
 * @implements CastsAttributes<Coordinates, Coordinates>
 */
readonly class CoordinatesCast implements CastsAttributes
{
    public function __construct(
        private string $latitudeColumn = 'latitude',
        private string $longitudeColumn = 'longitude',
    ) {
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Coordinates
    {
        if (array_key_exists($this->latitudeColumn, $attributes) === false) {
            return null;
        }

        if (array_key_exists($this->longitudeColumn, $attributes) === false) {
            return null;
        }

        $latitude = $attributes[$this->latitudeColumn];
        $longitude = $attributes[$this->longitudeColumn];

        if ($latitude === null || $longitude === null) {
            return null;
        }

        Assert::numeric($latitude);
        Assert::numeric($longitude);

        return new Coordinates((float) $latitude, (float) $longitude);
    }

    /**
     * @param array<string, mixed> $attributes
     *
     * @return array<string, float>
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): array
    {
        Assert::isInstanceOf($value, Coordinates::class);

        return [
            $this->latitudeColumn => $value->latitude,
            $this->longitudeColumn => $value->longitude,
        ];
    }
}
