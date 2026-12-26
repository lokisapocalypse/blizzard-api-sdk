<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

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
