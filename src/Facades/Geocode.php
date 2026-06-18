<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use Maarheeze\Geocode\Coordinates;
use Maarheeze\Geocode\Geocode as GeocodeContract;

/**
 * @method static ?Coordinates getCoordinatesForAddress(string $address)
 *
 * @see GeocodeContract
 */
class Geocode extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GeocodeContract::class;
    }
}
