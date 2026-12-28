<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;
use InvalidArgumentException;

/**
 * Media search endpoint, for the images of every kind of game data.
 */
class Media extends WorldOfWarcraft
{
    /**
     * Search the media, one page at a time. The api returns at most 1,000 results over all the pages.
     *
     * There's no way to get every result: different kinds of media share the same IDs, so they can't be told apart by ID.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['tags' => 'item']`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many media to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the media in `results` and the number of pages in `pageCount`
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

        return $this->fetchSearchPage($region, 'media', $namespace, $criteria, $orderBy, $page, $pageSize);
    }
}
