<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;
use Generator;
use InvalidArgumentException;

/**
 * Dungeon and raid encounter endpoints: the bosses in the dungeon journal, and the ones a character has killed.
 */
class Encounter extends WorldOfWarcraft
{
    /**
     * List every encounter in the dungeon journal.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the encounters
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/journal-encounter/index', $params);
    }

    /**
     * Get one encounter, with its creatures, loot and abilities.
     *
     * @param int $id the encounter's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the encounter
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/journal-encounter/$id", $params);
    }

    /**
     * Search the encounters, one page at a time. The api returns at most 1,000 results over all the pages.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['name.en_US' => 'Ragnaros']`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many encounters to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the encounters in `results` and the number of pages in `pageCount`
     * @throws InvalidArgumentException if the criteria include a parameter the search sets itself, such as `_page`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function search(
        array $criteria = [],
        ?string $orderBy = null,
        int $page = 1,
        int $pageSize = 100,
        Region $region = Region::Us
    ): array {
        $namespace = $region->staticNamespace($this->gameVersion);

        return $this->fetchSearchPage($region, 'journal-encounter', $namespace, $criteria, $orderBy, $page, $pageSize);
    }

    /**
     * Search the encounters and get every result, in order of ID, even if there are more than 1,000.
     *
     * Requests are made as the results are read, so that's when a failed one throws its BlizzardException.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, except `id`
     * @param int $pageSize how many encounters to request at a time, from 1 to 1,000: more means fewer but slower requests
     * @param Region $region the region to get the data from
     * @return Generator<int, array<mixed>> the encounters, each with its fields in `data`
     * @throws InvalidArgumentException if the criteria include `id` or a parameter the search sets itself
     */
    public function searchAll(array $criteria = [], int $pageSize = 100, Region $region = Region::Us): Generator
    {
        $namespace = $region->staticNamespace($this->gameVersion);

        return $this->fetchSearchResults($region, 'journal-encounter', $namespace, $criteria, $pageSize);
    }

    /**
     * Get an index of a character's encounters, which links to their dungeons and raids.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the links to the dungeon and raid encounters
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/encounters'), $params);
    }

    /**
     * Get the dungeon bosses a character has killed, by expansion.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the dungeon encounters
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function dungeonsForCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/encounters/dungeons'), $params);
    }

    /**
     * Get the raid bosses a character has killed, by expansion.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the raid encounters
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function raidsForCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/encounters/raids'), $params);
    }
}
