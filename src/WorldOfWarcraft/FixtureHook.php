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
 * Housing fixture hook endpoints: the places on a fixture where another one can go.
 */
class FixtureHook extends WorldOfWarcraft
{
    /**
     * List every fixture hook.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the fixture hooks
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/fixture-hook/index', $params);
    }

    /**
     * Get one fixture hook, with the kind of fixture it takes and the fixture it's on.
     *
     * @param int $id the fixture hook's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the fixture hook
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/fixture-hook/$id", $params);
    }

    /**
     * Search the fixture hooks, one page at a time. The api returns at most 1,000 results over all the pages.
     *
     * The results have only the ID of each hook, so use get() for the rest.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['id' => 2503]`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many fixture hooks to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the fixture hooks in `results` and the number of pages in `pageCount`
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

        return $this->fetchSearchPage($region, 'fixture-hook', $namespace, $criteria, $orderBy, $page, $pageSize);
    }

    /**
     * Search the fixture hooks and get every result, in order of ID, even if there are more than 1,000.
     *
     * Requests are made as the results are read, so that's when a failed one throws its BlizzardException. They
     * have only the ID of each hook, so use get() for the rest.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, except `id`
     * @param int $pageSize how many fixture hooks to request at a time, from 1 to 1,000: more means fewer but slower requests
     * @param Region $region the region to get the data from
     * @return Generator<int, array<mixed>> the fixture hooks, each with its fields in `data`
     * @throws InvalidArgumentException if the criteria include `id` or a parameter the search sets itself
     */
    public function searchAll(array $criteria = [], int $pageSize = 100, Region $region = Region::Us): Generator
    {
        $namespace = $region->staticNamespace($this->gameVersion);

        return $this->fetchSearchResults($region, 'fixture-hook', $namespace, $criteria, $pageSize);
    }
}
