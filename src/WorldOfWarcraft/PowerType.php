<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Power type endpoints: what abilities cost, such as mana, rage and energy.
 */
class PowerType extends WorldOfWarcraft
{
    /**
     * List every power type.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the power types
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/power-type/index', $params);
    }

    /**
     * Get one power type.
     *
     * @param int $id the power type's id, which is 0 for mana
     * @param Region $region the region to get the data from
     * @return array<mixed> the power type
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/power-type/$id", $params);
    }
}
