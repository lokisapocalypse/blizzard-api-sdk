<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * PvP season, leaderboard and tier endpoints, and character PvP data.
 */
class Pvp extends WorldOfWarcraft
{
    /**
     * List the PvP seasons, and say which is the current one.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the seasons, with the current one in `current_season`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function seasonIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/pvp-season/index', $params);
    }

    /**
     * Get when a PvP season started, with links to its leaderboards and rewards.
     *
     * @param int $id the PvP season's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the season
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function season(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pvp-season/$id", $params);
    }

    /**
     * List a PvP season's leaderboards, one for each bracket.
     *
     * @param int $seasonId the PvP season's id, from seasonIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the leaderboards
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function leaderboardIndex(int $seasonId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pvp-season/$seasonId/pvp-leaderboard/index", $params);
    }

    /**
     * Get the best players in one bracket of a PvP season.
     *
     * @param int $seasonId the PvP season's id, from seasonIndex()
     * @param string $bracket the bracket, in any case, e.g. `2v2`, `3v3`, `rbg` or `shuffle-mage-frost`
     * @param Region $region the region to get the data from
     * @return array<mixed> the leaderboard, with the players in `entries`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404, e.g. for a season without that bracket
     * @throws BlizzardException if the request fails for any other reason
     */
    public function leaderboard(int $seasonId, string $bracket, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        $path = "/data/wow/pvp-season/$seasonId/pvp-leaderboard/" . $this->pathSegment($bracket);

        return $this->fetch($region, $path, $params);
    }

    /**
     * Get a PvP season's rewards, with the rating each one takes.
     *
     * @param int $seasonId the PvP season's id, from seasonIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the rewards
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function rewards(int $seasonId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pvp-season/$seasonId/pvp-reward/index", $params);
    }

    /**
     * List the PvP regions, which Classic Era has its PvP seasons under.
     *
     * Blizzard documents this list, but when we checked in December 2026 it answered with a 404 for every version of the
     * game. In the US, the IDs that worked for Classic Era were 1 and 2.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the PvP regions
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function regionIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/pvp-region/index', $params);
    }

    /**
     * List a PvP region's seasons, and say which is the current one.
     *
     * @param int $pvpRegionId the PvP region's id, from regionIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the seasons, with the current one in `current_season`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function regionSeasonIndex(int $pvpRegionId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pvp-region/$pvpRegionId/pvp-season/index", $params);
    }

    /**
     * Get when a PvP region's season started, with links to its leaderboards and rewards.
     *
     * @param int $pvpRegionId the PvP region's id, from regionIndex()
     * @param int $id the PvP season's id, from regionSeasonIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the season
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function regionSeason(int $pvpRegionId, int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pvp-region/$pvpRegionId/pvp-season/$id", $params);
    }

    /**
     * List the leaderboards of a PvP region's season, one for each bracket.
     *
     * @param int $pvpRegionId the PvP region's id, from regionIndex()
     * @param int $seasonId the PvP season's id, from regionSeasonIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the leaderboards
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function regionLeaderboardIndex(int $pvpRegionId, int $seasonId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        $path = "/data/wow/pvp-region/$pvpRegionId/pvp-season/$seasonId/pvp-leaderboard/index";

        return $this->fetch($region, $path, $params);
    }

    /**
     * Get the best players in one bracket of a PvP region's season.
     *
     * @param int $pvpRegionId the PvP region's id, from regionIndex()
     * @param int $seasonId the PvP season's id, from regionSeasonIndex()
     * @param string $bracket the bracket, in any case, e.g. `2v2`, `3v3` or `5v5`
     * @param Region $region the region to get the data from
     * @return array<mixed> the leaderboard, with the players in `entries` if there are any
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404, e.g. for a season without that bracket
     * @throws BlizzardException if the request fails for any other reason
     */
    public function regionLeaderboard(
        int $pvpRegionId,
        int $seasonId,
        string $bracket,
        Region $region = Region::Us
    ): array {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        $path = "/data/wow/pvp-region/$pvpRegionId/pvp-season/$seasonId/pvp-leaderboard/" . $this->pathSegment($bracket);

        return $this->fetch($region, $path, $params);
    }

    /**
     * Get the rewards of a PvP region's season, with the rating each one takes.
     *
     * @param int $pvpRegionId the PvP region's id, from regionIndex()
     * @param int $seasonId the PvP season's id, from regionSeasonIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the rewards
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function regionRewards(int $pvpRegionId, int $seasonId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        $path = "/data/wow/pvp-region/$pvpRegionId/pvp-season/$seasonId/pvp-reward/index";

        return $this->fetch($region, $path, $params);
    }

    /**
     * List every PvP tier, such as Combatant and Gladiator.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the tiers
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function tierIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/pvp-tier/index', $params);
    }

    /**
     * Get one PvP tier, with its bracket and the ratings it covers.
     *
     * @param int $id the tier's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the tier
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function tier(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pvp-tier/$id", $params);
    }

    /**
     * Get a PvP tier's icon.
     *
     * @param int $id the tier's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function tierMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/pvp-tier/$id", $params);
    }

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
