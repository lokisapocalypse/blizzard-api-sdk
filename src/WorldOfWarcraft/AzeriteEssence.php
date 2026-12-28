<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;
use InvalidArgumentException;

/**
 * Azerite essence endpoints: the powers for the Heart of Azeroth, from the Battle for Azeroth expansion.
 */
class AzeriteEssence extends WorldOfWarcraft
{
    /**
     * List every azerite essence.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the azerite essences
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/azerite-essence/index', $params);
    }

    /**
     * Get one azerite essence, with its powers at each rank and the specializations that can use it.
     *
     * @param int $id the azerite essence's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the azerite essence
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/azerite-essence/$id", $params);
    }

    /**
     * Get an azerite essence's icon.
     *
     * @param int $id the azerite essence's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the azerite essence's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function media(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/azerite-essence/$id", $params);
    }

    /**
     * Search the azerite essences, one page at a time.
     *
     * The results have no `id`, only a link with it in `key`. So this service has no searchAll(), which goes by ID, but
     * every essence fits on one page.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['allowed_specializations.id' => 65]`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many azerite essences to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the azerite essences in `results` and the number of pages in `pageCount`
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

        return $this->fetchSearchPage($region, 'azerite-essence', $namespace, $criteria, $orderBy, $page, $pageSize);
    }
}
