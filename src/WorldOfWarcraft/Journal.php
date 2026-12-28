<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Dungeon journal endpoints: expansions, and their dungeons and raids. The Encounter service has the bosses.
 */
class Journal extends WorldOfWarcraft
{
    /**
     * List every expansion in the dungeon journal.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the expansions, in `tiers`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function expansionIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/journal-expansion/index', $params);
    }

    /**
     * Get one expansion, with its dungeons and raids.
     *
     * @param int $id the expansion's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the expansion
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function expansion(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/journal-expansion/$id", $params);
    }

    /**
     * List every dungeon and raid.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the instances
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function instanceIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/journal-instance/index', $params);
    }

    /**
     * Get one dungeon or raid, with its encounters and difficulty modes.
     *
     * @param int $id the instance's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the instance
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function instance(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/journal-instance/$id", $params);
    }

    /**
     * Get a dungeon or raid's image.
     *
     * @param int $id the instance's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the instance's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function instanceMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/journal-instance/$id", $params);
    }
}
