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
 * Housing decor endpoints, and the decor a character has collected.
 */
class Decor extends WorldOfWarcraft
{
    /**
     * List all the housing decor.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the decor
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/decor/index', $params);
    }

    /**
     * Get one piece of decor, with its item.
     *
     * @param int $id the decor's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the piece of decor
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/decor/$id", $params);
    }

    /**
     * Search the decor, one page at a time. The api returns at most 1,000 results over all the pages.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['name.en_US' => 'Fireplace']`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many pieces of decor to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the decor in `results` and the number of pages in `pageCount`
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

        return $this->fetchSearchPage($region, 'decor', $namespace, $criteria, $orderBy, $page, $pageSize);
    }

    /**
     * Search the decor and get every result, in order of ID, even if there are more than 1,000.
     *
     * Requests are made as the results are read, so that's when a failed one throws its BlizzardException.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, except `id`
     * @param int $pageSize how many pieces of decor to request at a time, from 1 to 1,000: more means fewer but slower requests
     * @param Region $region the region to get the data from
     * @return Generator<int, array<mixed>> the decor, each with its fields in `data`
     * @throws InvalidArgumentException if the criteria include `id` or a parameter the search sets itself
     */
    public function searchAll(array $criteria = [], int $pageSize = 100, Region $region = Region::Us): Generator
    {
        $namespace = $region->staticNamespace($this->gameVersion);

        return $this->fetchSearchResults($region, 'decor', $namespace, $criteria, $pageSize);
    }

    /**
     * Get the housing decor collected for the given character.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the decor collection
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/collections/decor'), $params);
    }
}
