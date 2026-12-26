<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Toy endpoints: game data, and a character's toys.
 */
class Toy extends WorldOfWarcraft
{
    /**
     * List every toy.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the toys
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/toy/index', $params);
    }

    /**
     * Get one toy, with where it comes from.
     *
     * @param int $id the toy's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the toy
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/toy/$id", $params);
    }

    /**
     * Get the toys collected for the given character.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the toy collection
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/collections/toys'), $params);
    }
}
