<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel\Model;

use Illuminate\Container\Container;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Database\Eloquent\Attributes\CollectedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Maarheeze\Geocode\Coordinates;
use Maarheeze\Geocode\Laravel\Collections\GeocodeCacheEntryCollection;
use Maarheeze\Geocode\Laravel\Database\Factories\GeocodeCacheEntryFactory;
use Maarheeze\Geocode\Laravel\Model\Casts\CoordinatesCast;
use Webmozart\Assert\Assert;

/**
 * @property string $address
 * @property ?Coordinates $coordinates
 * @property Carbon $created_at
 * @property int $id
 * @property float $latitude
 * @property float $longitude
 * @property Carbon $updated_at
 */
#[CollectedBy(GeocodeCacheEntryCollection::class)]
class GeocodeCacheEntry extends Model
{
    /** @use HasFactory<GeocodeCacheEntryFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'address',
        'coordinates',
    ];

    public function getTable(): string
    {
        $repository = Container::getInstance()->make(Repository::class);

        $table = $repository->get('geocode.cache.table');
        Assert::string($table);

        return $table;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'coordinates' => CoordinatesCast::class,
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    protected static function newFactory(): GeocodeCacheEntryFactory
    {
        return GeocodeCacheEntryFactory::new();
    }
}
