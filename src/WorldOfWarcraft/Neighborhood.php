<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Housing neighborhood endpoints.
 */
class Neighborhood extends WorldOfWarcraft
{
    /**
     * List the neighborhood maps, the zones that neighborhoods are copies of.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the maps
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function mapIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/neighborhood-map/index', $params);
    }

    /**
     * Get one neighborhood map.
     *
     * @param int $id the map's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the map
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function map(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/neighborhood-map/$id", $params);
    }

    /**
     * Get one neighborhood, with its name and map.
     *
     * @param int $mapId the neighborhood map's id, from mapIndex()
     * @param int $id the neighborhood's id, which the api has no list of
     * @param Region $region the region to get the data from
     * @return array<mixed> the neighborhood
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $mapId, int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/neighborhood-map/$mapId/neighborhood/$id", $params);
    }
}
