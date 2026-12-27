<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Mythic+ dungeon, affix, season and leaderboard endpoints, and character keystone profiles.
 */
class MythicPlus extends WorldOfWarcraft
{
    /**
     * Get links to the lists of Mythic+ dungeons and seasons.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the links
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/mythic-keystone/index', $params);
    }

    /**
     * List every keystone affix.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the affixes
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function affixIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/keystone-affix/index', $params);
    }

    /**
     * Get one keystone affix, with its description.
     *
     * @param int $id the affix's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the affix
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function affix(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/keystone-affix/$id", $params);
    }

    /**
     * Get a keystone affix's icon.
     *
     * @param int $id the affix's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function affixMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/keystone-affix/$id", $params);
    }

    /**
     * List the Mythic+ dungeons.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the dungeons
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function dungeonIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/mythic-keystone/dungeon/index', $params);
    }

    /**
     * Get one Mythic+ dungeon, with the times to beat to upgrade a keystone.
     *
     * @param int $id the Mythic+ dungeon's id, from dungeonIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the dungeon
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function dungeon(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/mythic-keystone/dungeon/$id", $params);
    }

    /**
     * List the Mythic+ periods, which are a week long, and say which is the current one.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the periods, with the current one in `current_period`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function periodIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/mythic-keystone/period/index', $params);
    }

    /**
     * Get when a Mythic+ period starts and ends.
     *
     * @param int $id the period's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the period
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function period(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/mythic-keystone/period/$id", $params);
    }

    /**
     * List the Mythic+ seasons, and say which is the current one.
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

        return $this->fetch($region, '/data/wow/mythic-keystone/season/index', $params);
    }

    /**
     * Get when a Mythic+ season started, and its periods.
     *
     * @param int $id the Mythic+ season's id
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

        return $this->fetch($region, "/data/wow/mythic-keystone/season/$id", $params);
    }

    /**
     * List a connected realm's current Mythic+ leaderboards, one for each dungeon.
     *
     * @param int $connectedRealmId the connected realm's id, linked to by Realm::get()
     * @param Region $region the region to get the data from
     * @return array<mixed> the leaderboards
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function leaderboardIndex(int $connectedRealmId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/connected-realm/$connectedRealmId/mythic-leaderboard/index", $params);
    }

    /**
     * Get a connected realm's best Mythic+ runs of one dungeon in one period.
     *
     * @param int $connectedRealmId the connected realm's id, linked to by Realm::get()
     * @param int $dungeonId the Mythic+ dungeon's id, from leaderboardIndex()
     * @param int $periodId the period's id, from periodIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the leaderboard, with the runs in `leading_groups`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404, e.g. for a period with no leaderboard
     * @throws BlizzardException if the request fails for any other reason
     */
    public function leaderboard(
        int $connectedRealmId,
        int $dungeonId,
        int $periodId,
        Region $region = Region::Us
    ): array {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        $path = "/data/wow/connected-realm/$connectedRealmId/mythic-leaderboard/$dungeonId/period/$periodId";

        return $this->fetch($region, $path, $params);
    }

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
