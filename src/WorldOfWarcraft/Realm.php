<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;
use Fusani\Blizzard\WorldOfWarcraft\Response\RealmDetails;
use Generator;
use InvalidArgumentException;

/**
 * Realm endpoints.
 */
class Realm extends WorldOfWarcraft
{
    /**
     * Get all the realms for the specified region.
     *
     * @param Region $region the region
     * @return array<mixed> the realm index
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/realm/index', $params);
    }

    /**
     * Get one realm, with its type and time zone, and a link to its connected realm.
     *
     * @param string $realm the realm's slug, in any case, e.g. `area-52`
     * @param Region $region the region to get the data from
     * @return array<mixed> the realm
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/realm/' . $this->pathSegment($realm), $params);
    }

    /**
     * Get one realm as an object with typed properties, including the ID of its connected realm.
     *
     * Without a locale, names are in English. raw() on the result has every translation.
     *
     * @param string $realm the realm's slug, in any case, e.g. `area-52`
     * @param Region $region the region to get the data from
     * @return RealmDetails
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason, or a field isn't as expected
     */
    public function getTyped(string $realm, Region $region = Region::Us): RealmDetails
    {
        return new RealmDetails($this->get($realm, $region));
    }

    /**
     * Search the realms, one page at a time. The api returns at most 1,000 results over all the pages.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['timezone' => 'America/New_York']`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many realms to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the realms in `results` and the number of pages in `pageCount`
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

        return $this->fetchSearchPage($region, 'realm', $namespace, $criteria, $orderBy, $page, $pageSize);
    }

    /**
     * Search the realms and get every result, in order of ID, even if there are more than 1,000.
     *
     * Requests are made as the results are read, so that's when a failed one throws its BlizzardException.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, except `id`
     * @param int $pageSize how many realms to request at a time, from 1 to 1,000: more means fewer but slower requests
     * @param Region $region the region to get the data from
     * @return Generator<int, array<mixed>> the realms, each with its fields in `data`
     * @throws InvalidArgumentException if the criteria include `id` or a parameter the search sets itself
     */
    public function searchAll(array $criteria = [], int $pageSize = 100, Region $region = Region::Us): Generator
    {
        $namespace = $region->dynamicNamespace($this->gameVersion);

        return $this->fetchSearchResults($region, 'realm', $namespace, $criteria, $pageSize);
    }

    /**
     * Old name of index().
     *
     * @deprecated since 2.4.0, removed in 3.0: use index() instead
     *
     * @param Region $region the region
     * @return array<mixed> the realm index
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getAllRealmsByRegion(Region $region = Region::Us): array
    {
        return self::index($region);
    }
}
