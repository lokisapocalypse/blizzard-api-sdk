<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(GameRegion::class)]
class GameRegionTest extends ServiceTestCase
{
    /**
     * Checks that the region index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $gameRegion = $this->serviceExpecting(
            GameRegion::class,
            '/data/wow/region/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['regions' => []]
        );

        $this->assertSame(['regions' => []], $gameRegion->index(Region::Eu));
    }

    /**
     * Checks that the region index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $gameRegion = $this->serviceExpecting(
            GameRegion::class,
            '/data/wow/region/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['regions' => []],
            Locale::EnUs
        );

        $this->assertSame(['regions' => []], $gameRegion->index());
    }

    /**
     * Checks that a region's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $gameRegion = $this->serviceExpecting(
            GameRegion::class,
            '/data/wow/region/3',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $gameRegion->get(3, Region::Eu));
    }

    /**
     * Checks that a region's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $gameRegion = $this->serviceExpecting(
            GameRegion::class,
            '/data/wow/region/3',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $gameRegion->get(3));
    }
}
