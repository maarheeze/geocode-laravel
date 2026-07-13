# maarheeze/geocode-laravel

**Laravel integration for [maarheeze/geocode](https://github.com/maarheeze/geocode).**

This package wires the tiny, typed [geocode](https://github.com/maarheeze/geocode) library into Laravel: it binds the `Geocode` service in the container from config, ships a facade, and an optional database cache so repeated lookups don't hit the geocoding provider again.

## Installation

```bash
composer require maarheeze/geocode-laravel
```

The package auto-registers via Laravel's package discovery, but make sure you run the migrations if you enable caching.

## Configuration

Choose which driver resolves addresses. Defaults to `google`:

```dotenv
GEOCODE_DRIVER=google
```

Available drivers:

- `google` — uses the Google Maps API and requires an API key (see below).
- `pdok` — uses the Dutch [PDOK Locatieserver](https://www.pdok.nl/) and needs no API key.

When using the `google` driver, set your Google Maps API key:

```dotenv
GEOCODE_GOOGLE_MAPS_API_KEY=your-key
```

And you might want to override these default settings:

```dotenv
GEOCODE_CACHE_ENABLED=true
GEOCODE_CACHE_TABLE=geocode_cache
```

### Publishing the config

To customize settings beyond the environment variables, publish the config file to `config/geocode.php`:

```bash
php artisan vendor:publish --tag=geocode-config
```

## Usage

The `Maarheeze\Geocode\Geocode` contract is bound in the container, so inject it anywhere:

```php
use Maarheeze\Geocode\Geocode;

class StoreController
{
    public function __construct(
        private readonly Geocode $geocode,
    ) {
    }

    public function show(): void
    {
        $coordinates = $this->geocode->getCoordinatesForAddress('Stationsstraat 1, Maarheeze');

        if ($coordinates !== null) {
            // $coordinates->latitude, $coordinates->longitude
        }
    }
}
```

Or via the facade:

```php
use Maarheeze\Geocode\Laravel\Facades\Geocode;

$coordinates = Geocode::getCoordinatesForAddress('Stationsstraat 1, Maarheeze');
```

### Distance

`Coordinates` can measure the great-circle distance to another `Coordinates`, returning a `Distance` you can read in meters or kilometers:

```php
use Maarheeze\Geocode\Laravel\Facades\Geocode;

$eindhoven = Geocode::getCoordinatesForAddress('Eindhoven');
$maarheeze = Geocode::getCoordinatesForAddress('Maarheeze');

if ($eindhoven === null || $maarheeze === null) {
    // One of the addresses could not be resolved.
    return;
}

echo $eindhoven->distanceTo($maarheeze)->asKilometers(); // e.g. 18.7
```

### Caching

When `geocode.cache.enabled` is `true`, the bound service is wrapped in a `CachingGeocode` decorator. Every resolved address is stored in the cache table (keyed by the address string) and subsequent lookups of the same address are served from the database without calling the API. Addresses that cannot be resolved are not cached. Caching is transparent — consumers keep using the same `Geocode` contract.

## License

MIT
