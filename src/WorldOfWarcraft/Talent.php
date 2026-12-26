<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Talent endpoints: talents, PvP talents and talent trees.
 */
class Talent extends WorldOfWarcraft
{
    /**
     * List every talent.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the talents
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/talent/index', $params);
    }

    /**
     * Get one talent.
     *
     * @param int $id the talent's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the talent
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/talent/$id", $params);
    }

    /**
     * List every PvP talent.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the PvP talents
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function pvpIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/pvp-talent/index', $params);
    }

    /**
     * Get one PvP talent.
     *
     * @param int $id the PvP talent's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the PvP talent
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function pvp(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pvp-talent/$id", $params);
    }

    /**
     * List every class, specialization and hero talent tree. Class and specialization trees have no id of their own in
     * the list: it's in their link.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the talent trees
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function treeIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/talent-tree/index', $params);
    }

    /**
     * Get every node in a class's talent tree, for all of its specializations.
     *
     * @param int $id the tree's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the talent tree
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function tree(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/talent-tree/$id", $params);
    }

    /**
     * Get the talent tree one specialization uses: its class, specialization and hero talents.
     *
     * @param int $id the tree's id
     * @param int $specializationId the specialization's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the talent tree
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function treeForSpecialization(int $id, int $specializationId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/talent-tree/$id/playable-specialization/$specializationId", $params);
    }
}
