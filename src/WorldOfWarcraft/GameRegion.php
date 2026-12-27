<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Region endpoints: how the game itself identifies a region. To choose where a request goes, use the Region enum.
 */
class GameRegion extends WorldOfWarcraft
{
    /**
     * List the api's regions. The api gives only a link to each one, with its id after `/region/`.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> links to the regions
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/region/index', $params);
    }

    /**
     * Get one region: its name and tag, e.g. `US`.
     *
     * @param int $id the region's id, from index()
     * @param Region $region the region to get the data from
     * @return array<mixed> the region
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/region/$id", $params);
    }
}
