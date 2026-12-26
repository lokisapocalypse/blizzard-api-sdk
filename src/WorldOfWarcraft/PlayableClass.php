<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Playable class endpoints.
 */
class PlayableClass extends WorldOfWarcraft
{
    /**
     * List every playable class.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the classes
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/playable-class/index', $params);
    }

    /**
     * Get one playable class, with its specializations and the races that can be it.
     *
     * @param int $id the class's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the class
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/playable-class/$id", $params);
    }

    /**
     * Get a playable class's icon.
     *
     * @param int $id the class's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the class's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function media(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/playable-class/$id", $params);
    }

    /**
     * Get a playable class's PvP talent slots, and the level each one unlocks at.
     *
     * @param int $id the class's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the slots
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function pvpTalentSlots(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/playable-class/$id/pvp-talent-slots", $params);
    }
}
