<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Covenant and conduit endpoints, from the Shadowlands expansion.
 */
class Covenant extends WorldOfWarcraft
{
    /**
     * List every covenant, and the other factions the api counts as one.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the covenants
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/covenant/index', $params);
    }

    /**
     * Get one covenant, with its abilities, soulbinds and renown rewards.
     *
     * @param int $id the covenant's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the covenant
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/covenant/$id", $params);
    }

    /**
     * Get a covenant's icon.
     *
     * @param int $id the covenant's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the covenant's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function media(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/covenant/$id", $params);
    }

    /**
     * List every conduit, the powers that can be added to a soulbind.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the conduits
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function conduitIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/covenant/conduit/index', $params);
    }

    /**
     * Get one conduit, with its item, the kind of socket it fits and its ranks.
     *
     * @param int $id the conduit's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the conduit
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function conduit(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/covenant/conduit/$id", $params);
    }
}
