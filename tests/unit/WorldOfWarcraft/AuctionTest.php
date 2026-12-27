<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Auction::class)]
class AuctionTest extends ServiceTestCase
{
    /**
     * Checks that a connected realm's auctions request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testForConnectedRealm(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/connected-realm/11/auctions',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['auctions' => []]
        );

        $this->assertSame(['auctions' => []], $auction->forConnectedRealm(11, Region::Eu));
    }

    /**
     * Checks that a connected realm's auctions request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForConnectedRealmDefaultsToUs(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/connected-realm/11/auctions',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['auctions' => []],
            Locale::EnUs
        );

        $this->assertSame(['auctions' => []], $auction->forConnectedRealm(11));
    }

    /**
     * Checks that the commodities request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testCommodities(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/auctions/commodities',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['auctions' => []]
        );

        $this->assertSame(['auctions' => []], $auction->commodities(Region::Eu));
    }

    /**
     * Checks that the commodities request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCommoditiesDefaultsToUs(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/auctions/commodities',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['auctions' => []],
            Locale::EnUs
        );

        $this->assertSame(['auctions' => []], $auction->commodities());
    }

    /**
     * Checks that the auction house index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testHouseIndex(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/connected-realm/4408/auctions/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['auctions' => []]
        );

        $this->assertSame(['auctions' => []], $auction->houseIndex(4408, Region::Eu));
    }

    /**
     * Checks that the auction house index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testHouseIndexDefaultsToUs(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/connected-realm/4408/auctions/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['auctions' => []],
            Locale::EnUs
        );

        $this->assertSame(['auctions' => []], $auction->houseIndex(4408));
    }

    /**
     * Checks that an auction house's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testHouse(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/connected-realm/4408/auctions/2',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['auctions' => []]
        );

        $this->assertSame(['auctions' => []], $auction->house(4408, 2, Region::Eu));
    }

    /**
     * Checks that an auction house's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testHouseDefaultsToUs(): void
    {
        $auction = $this->serviceExpecting(
            Auction::class,
            '/data/wow/connected-realm/4408/auctions/2',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['auctions' => []],
            Locale::EnUs
        );

        $this->assertSame(['auctions' => []], $auction->house(4408, 2));
    }
}
