<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * WoW Token endpoint: what a token costs in gold.
 */
class WowToken extends WorldOfWarcraft
{
    /**
     * Get the WoW Token's current price in a region, in copper (10,000 copper is 1 gold), and when it last changed.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the price and when it was updated
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/token/index', $params);
    }
}
