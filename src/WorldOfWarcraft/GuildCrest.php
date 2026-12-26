<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Guild crest endpoints: the parts that guilds' crests are made of.
 */
class GuildCrest extends WorldOfWarcraft
{
    /**
     * Get the borders, emblems and colors a crest can have.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the crest parts
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/guild-crest/index', $params);
    }

    /**
     * Get a crest border's image.
     *
     * @param int $id the border's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the border's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function borderMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/guild-crest/border/$id", $params);
    }

    /**
     * Get a crest emblem's image.
     *
     * @param int $id the emblem's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the emblem's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function emblemMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/guild-crest/emblem/$id", $params);
    }
}
