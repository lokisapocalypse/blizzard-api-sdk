<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Character PvP endpoints.
 */
class Pvp extends WorldOfWarcraft
{
    /**
     * Get a character's PvP summary: honor, battleground statistics and links to their rated brackets.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the PvP summary
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/pvp-summary'), $params);
    }

    /**
     * Get a character's rating and match statistics in one PvP bracket.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param string $bracket the bracket, in any case, e.g. `2v2`, `3v3`, `rbg` or `shuffle-mage-frost`
     * @param Region $region the region the realm is in
     * @return array<mixed> the bracket's statistics
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404, e.g. for a bracket they haven't played
     * @throws BlizzardException if the request fails for any other reason
     */
    public function bracketForCharacter(
        string $character,
        string $realm,
        string $bracket,
        Region $region = Region::Us
    ): array {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        $path = $this->characterPath($realm, $character, '/pvp-bracket/' . $this->pathSegment($bracket));

        return $this->fetch($region, $path, $params);
    }
}
