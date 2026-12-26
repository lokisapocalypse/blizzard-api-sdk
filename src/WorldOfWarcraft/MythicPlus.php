<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Mythic+ keystone profile endpoints.
 */
class MythicPlus extends WorldOfWarcraft
{
    /**
     * Get the Mythic+ keystone profile for a character.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region
     * @return array<mixed> the keystone profile
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/mythic-keystone-profile'), $params);
    }

    /**
     * Get a character's best Mythic+ runs in one season.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param int $season the Mythic+ season's id, from the `seasons` list in forCharacter()
     * @param Region $region the region the realm is in
     * @return array<mixed> the season's best runs
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404, e.g. for a season they haven't played
     * @throws BlizzardException if the request fails for any other reason
     */
    public function seasonForCharacter(
        string $character,
        string $realm,
        int $season,
        Region $region = Region::Us
    ): array {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        $path = $this->characterPath($realm, $character, '/mythic-keystone-profile/season/' . $season);

        return $this->fetch($region, $path, $params);
    }

    /**
     * Old name of forCharacter().
     *
     * @deprecated since 2.4.0, removed in 3.0: use forCharacter() instead
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region
     * @return array<mixed> the keystone profile
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getProfileForCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        return self::forCharacter($character, $realm, $region);
    }
}
