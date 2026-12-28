<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Character house endpoints.
 */
class House extends WorldOfWarcraft
{
    /**
     * Get a summary of one of a character's houses.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param int $number which of the character's houses to get, from 1
     * @param Region $region the region the realm is in
     * @return array<mixed> the house
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404, e.g. for a house they don't have
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, int $number, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, "/house/house-$number"), $params);
    }
}
