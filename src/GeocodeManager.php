<?php

declare(strict_types=1);

namespace Maarheeze\Geocode\Laravel;

use Illuminate\Support\Manager;
use Maarheeze\Geocode\Geocode;
use Maarheeze\Geocode\GeocodeFactory;
use Webmozart\Assert\Assert;

use function array_key_exists;
use function sprintf;

class GeocodeManager extends Manager
{
    public function getDefaultDriver(): string
    {
        $driver = $this->config->get('geocode.driver');

        Assert::string($driver);

        return $driver;
    }

    /**
     * @param string $driver
     */
    protected function createDriver($driver): Geocode
    {
        if (array_key_exists($driver, $this->customCreators) === true) {
            $geocode = $this->callCustomCreator($driver);

            Assert::isInstanceOf($geocode, Geocode::class);

            return $geocode;
        }

        $config = $this->config->get(sprintf('geocode.drivers.%s', $driver), []);

        Assert::isMap($config);
        Assert::allString($config);

        return GeocodeFactory::create($driver, $config);
    }
}
