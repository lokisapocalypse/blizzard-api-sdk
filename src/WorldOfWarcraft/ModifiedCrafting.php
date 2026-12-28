<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Modified crafting endpoints: the optional reagents that change what a recipe makes.
 */
class ModifiedCrafting extends WorldOfWarcraft
{
    /**
     * Get links to the lists of categories and reagent slot types.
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
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/modified-crafting/index', $params);
    }

    /**
     * List every category of optional reagent.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the categories
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function categoryIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/modified-crafting/category/index', $params);
    }

    /**
     * Get one category of optional reagent.
     *
     * @param int $id the category's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the category
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function category(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/modified-crafting/category/$id", $params);
    }

    /**
     * List every type of slot a recipe can have for optional reagents.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the reagent slot types, in `slot_types`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function reagentSlotTypeIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/modified-crafting/reagent-slot-type/index', $params);
    }

    /**
     * Get one reagent slot type, with the categories that fit in it.
     *
     * @param int $id the reagent slot type's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the reagent slot type
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function reagentSlotType(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/modified-crafting/reagent-slot-type/$id", $params);
    }
}
