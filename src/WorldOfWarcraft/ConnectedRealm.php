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
 * Connected realm endpoints: groups of realms whose players share an auction house and Mythic+ leaderboards.
 */
class ConnectedRealm extends WorldOfWarcraft
{
    /**
     * List every connected realm. The api gives only a link to each one, with its id after `/connected-realm/`.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> links to the connected realms
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/connected-realm/index', $params);
    }

    /**
     * Get one connected realm: its realms, and whether it is up, full or has a queue.
     *
     * @param int $id the connected realm's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the connected realm
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/connected-realm/$id", $params);
    }

    /**
     * Search the connected realms, one page at a time. The api returns at most 1,000 results over all the pages.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['status.type' => 'UP']`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many connected realms to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the connected realms in `results` and the number of pages in `pageCount`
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
        $namespace = $region->dynamicNamespace($this->gameVersion);

        return $this->fetchSearchPage($region, 'connected-realm', $namespace, $criteria, $orderBy, $page, $pageSize);
    }

    /**
     * Search the connected realms and get every result, in order of ID, even if there are more than 1,000.
     *
     * Requests are made as the results are read, so that's when a failed one throws its BlizzardException.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, except `id`
     * @param int $pageSize how many to request at a time, from 1 to 1,000: more means fewer but slower requests
     * @param Region $region the region to get the data from
     * @return Generator<int, array<mixed>> the connected realms, each with its fields in `data`
     * @throws InvalidArgumentException if the criteria include `id` or a parameter the search sets itself
     */
    public function searchAll(array $criteria = [], int $pageSize = 100, Region $region = Region::Us): Generator
    {
        $namespace = $region->dynamicNamespace($this->gameVersion);

        return $this->fetchSearchResults($region, 'connected-realm', $namespace, $criteria, $pageSize);
    }
}
