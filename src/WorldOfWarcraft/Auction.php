<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Auction house endpoints: what is for sale on a connected realm, and the commodities a whole region shares.
 *
 * Prices are in copper: 10,000 copper is 1 gold.
 */
class Auction extends WorldOfWarcraft
{
    /**
     * Get every auction on a connected realm, except commodities.
     *
     * This works for retail and Classic. The api answers with 404 for the Anniversary realms and Classic Era.
     *
     * @param int $connectedRealmId the connected realm's id, from the connected realm service
     * @param Region $region the region to get the data from
     * @return array<mixed> the auctions
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forConnectedRealm(int $connectedRealmId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/connected-realm/$connectedRealmId/auctions", $params);
    }

    /**
     * Get every commodity for sale in a region: items that stack, such as ore and potions.
     *
     * The response is one of the largest the api sends, so it can need more time and memory than the defaults allow.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the commodity auctions
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function commodities(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/auctions/commodities', $params);
    }

    /**
     * List the auction houses of an Anniversary or Classic Era connected realm: Alliance, Horde and Blackwater.
     *
     * Classic answers with 404: use forConnectedRealm() for that and for retail.
     *
     * @param int $connectedRealmId the connected realm's id, from the connected realm service
     * @param Region $region the region to get the data from
     * @return array<mixed> the auction houses
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function houseIndex(int $connectedRealmId, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/connected-realm/$connectedRealmId/auctions/index", $params);
    }

    /**
     * Get every auction in one of an Anniversary or Classic Era connected realm's auction houses.
     *
     * In December 2026 the api answered with 404 for every house we tried, although houseIndex() links to them.
     *
     * @param int $connectedRealmId the connected realm's id, from the connected realm service
     * @param int $id the auction house's id, from houseIndex()
     * @param Region $region the region to get the data from
     * @return array<mixed> the auctions
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function house(int $connectedRealmId, int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/connected-realm/$connectedRealmId/auctions/$id", $params);
    }
}
