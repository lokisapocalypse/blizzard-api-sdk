<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Tech talent endpoints: talents outside the usual trees, such as those of class halls and covenants.
 */
class TechTalent extends WorldOfWarcraft
{
    /**
     * List every tech talent.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the tech talents
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/tech-talent/index', $params);
    }

    /**
     * Get one tech talent, with its tree and its place in it.
     *
     * @param int $id the tech talent's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the tech talent
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/tech-talent/$id", $params);
    }

    /**
     * Get a tech talent's icon.
     *
     * @param int $id the tech talent's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the tech talent's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function media(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/tech-talent/$id", $params);
    }

    /**
     * List every tech talent tree. They have no names, only IDs.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the trees
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function treeIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/tech-talent-tree/index', $params);
    }

    /**
     * Get one tech talent tree, with its talents.
     *
     * @param int $id the tree's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the tree
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function tree(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/tech-talent-tree/$id", $params);
    }
}
