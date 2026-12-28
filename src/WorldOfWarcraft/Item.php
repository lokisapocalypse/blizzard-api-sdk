<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;
use Fusani\Blizzard\WorldOfWarcraft\Response\ItemDetails;
use Generator;
use InvalidArgumentException;

/**
 * Item endpoints: items, and their classes, subclasses and sets.
 */
class Item extends WorldOfWarcraft
{
    /**
     * Get the item by the associated id.
     *
     * @param int $id the item id
     * @param Region $region the region
     * @return array<mixed> the item
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/item/$id", $params);
    }

    /**
     * Get an item as a typed object, with its quality, level, class and prices.
     *
     * Many items in the Classic versions and WoW Forever have no Italian name, so this throws for them in that locale.
     *
     * @param int $id the item id
     * @param Region $region the region
     * @return ItemDetails the item
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason, or the response isn't as expected
     */
    public function getTyped(int $id, Region $region = Region::Us): ItemDetails
    {
        return new ItemDetails($this->get($id, $region));
    }

    /**
     * Get the item's media, which has its icon.
     *
     * @param int $id the item id
     * @param Region $region the region
     * @return array<mixed> the item media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function media(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/item/$id", $params);
    }

    /**
     * List every item class, such as weapons and armor.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the item classes
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function classIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/item-class/index', $params);
    }

    /**
     * Get one item class, with its subclasses.
     *
     * @param int $id the item class's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the item class
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function class(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/item-class/$id", $params);
    }

    /**
     * Get one subclass of an item class, such as one-handed swords.
     *
     * @param int $classId the item class's id
     * @param int $id the subclass's id, which is only unique within its class
     * @param Region $region the region to get the data from
     * @return array<mixed> the item subclass
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function subclass(int $classId, int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/item-class/$classId/item-subclass/$id", $params);
    }

    /**
     * List every item set.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the item sets
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function setIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/item-set/index', $params);
    }

    /**
     * Get one item set, with its items and set bonuses.
     *
     * @param int $id the item set's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the item set
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function set(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/item-set/$id", $params);
    }

    /**
     * Search the items, one page at a time. The api returns at most 1,000 results over all the pages.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, e.g. `['name.en_US' => 'Garrosh']`
     * @param string|null $orderBy the fields to sort by, e.g. `id:desc`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many items to put on a page, from 1 to 1,000
     * @param Region $region the region to get the data from
     * @return array<mixed> the page, with the items in `results` and the number of pages in `pageCount`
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

        return $this->fetchSearchPage($region, 'item', $namespace, $criteria, $orderBy, $page, $pageSize);
    }

    /**
     * Search the items and get every result, in order of ID, even if there are more than 1,000.
     *
     * Requests are made as the results are read, so that's when a failed one throws its BlizzardException.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field, except `id`
     * @param int $pageSize how many items to request at a time, from 1 to 1,000: more means fewer but slower requests
     * @param Region $region the region to get the data from
     * @return Generator<int, array<mixed>> the items, each with its fields in `data`
     * @throws InvalidArgumentException if the criteria include `id` or a parameter the search sets itself
     */
    public function searchAll(array $criteria = [], int $pageSize = 100, Region $region = Region::Us): Generator
    {
        $namespace = $region->staticNamespace($this->gameVersion);

        return $this->fetchSearchResults($region, 'item', $namespace, $criteria, $pageSize);
    }

    /**
     * Old name of get().
     *
     * @deprecated since 2.4.0, removed in 3.0: use get() instead
     *
     * @param int $id the item id
     * @param Region $region the region
     * @return array<mixed> the item
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getById(int $id, Region $region = Region::Us): array
    {
        return self::get($id, $region);
    }

    /**
     * Old name of media().
     *
     * @deprecated since 2.4.0, removed in 3.0: use media() instead
     *
     * @param int $id the item id
     * @param Region $region the region
     * @return array<mixed> the item media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getIcon(int $id, Region $region = Region::Us): array
    {
        return self::media($id, $region);
    }
}
