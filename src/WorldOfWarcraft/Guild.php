<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Guild endpoints. Blizzard serves them under its game data paths, but from the profile namespace.
 */
class Guild extends WorldOfWarcraft
{
    /**
     * Get a guild's summary: its faction, realm, crest, achievement points and member count.
     *
     * @param string $guild the guild's name or slug, in any case
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the guild is in
     * @return array<mixed> the guild
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(string $guild, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->guildPath($realm, $guild, ''), $params);
    }

    /**
     * Get the achievements a guild has earned.
     *
     * @param string $guild the guild's name or slug, in any case
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the guild is in
     * @return array<mixed> the guild's achievements
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function achievements(string $guild, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->guildPath($realm, $guild, '/achievements'), $params);
    }

    /**
     * Get a guild's recent activity, such as achievements earned and bosses killed.
     *
     * @param string $guild the guild's name or slug, in any case
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the guild is in
     * @return array<mixed> the guild's activity
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function activity(string $guild, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->guildPath($realm, $guild, '/activity'), $params);
    }

    /**
     * Get a guild's members and their ranks.
     *
     * @param string $guild the guild's name or slug, in any case
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the guild is in
     * @return array<mixed> the guild's roster
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function roster(string $guild, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->guildPath($realm, $guild, '/roster'), $params);
    }

    /**
     * Build the path of a guild endpoint. The realm is left out for versions without realms.
     *
     * @param string $realm the realm's slug
     * @param string $guild the guild's name or slug
     * @param string $endpoint what comes after the guild, with its leading slash, or an empty string
     * @return string
     * @throws NotFoundException if the realm or guild is `.` or `..`
     */
    private function guildPath(string $realm, string $guild, string $endpoint): string
    {
        $realmPath = $this->gameVersion->hasRealms() ? $this->pathSegment($realm) . '/' : '';
        $slug = str_replace(' ', '-', $guild);

        return '/data/wow/guild/' . $realmPath . $this->pathSegment($slug) . $endpoint;
    }
}
