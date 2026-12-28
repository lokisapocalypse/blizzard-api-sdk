<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;
use Fusani\Blizzard\WorldOfWarcraft\Response\CharacterProfile;

/**
 * Character profile endpoints: the summary, and whether a character still exists.
 */
class Character extends WorldOfWarcraft
{
    /**
     * Get a character's profile summary: level, race, class, guild, item level and more.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the profile summary
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, ''), $params);
    }

    /**
     * Get a character's profile summary as an object with typed properties.
     *
     * Without a locale, names are in English. raw() on the result has every translation.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return CharacterProfile
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason, or a field isn't as expected
     */
    public function forCharacterTyped(
        string $character,
        string $realm,
        Region $region = Region::Us
    ): CharacterProfile {
        return new CharacterProfile($this->forCharacter($character, $realm, $region));
    }

    /**
     * Check that a character is still valid, and get its ID.
     *
     * The API answers with a 404 for a character that no longer exists, so this can also throw instead of returning.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the `id`, and `is_valid`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function statusForCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/status'), $params);
    }
}
