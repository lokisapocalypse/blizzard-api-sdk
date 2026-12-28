<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Neighborhood::class)]
class NeighborhoodTest extends ServiceTestCase
{
    /**
     * Checks that the neighborhood map index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testMapIndex(): void
    {
        $neighborhood = $this->serviceExpecting(
            Neighborhood::class,
            '/data/wow/neighborhood-map/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['maps' => []]
        );

        $this->assertSame(['maps' => []], $neighborhood->mapIndex(Region::Eu));
    }

    /**
     * Checks that the neighborhood map index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMapIndexDefaultsToUs(): void
    {
        $neighborhood = $this->serviceExpecting(
            Neighborhood::class,
            '/data/wow/neighborhood-map/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['maps' => []],
            Locale::EnUs
        );

        $this->assertSame(['maps' => []], $neighborhood->mapIndex());
    }

    /**
     * Checks that a neighborhood map's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testMap(): void
    {
        $neighborhood = $this->serviceExpecting(
            Neighborhood::class,
            '/data/wow/neighborhood-map/3',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $neighborhood->map(3, Region::Eu));
    }

    /**
     * Checks that a neighborhood map's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMapDefaultsToUs(): void
    {
        $neighborhood = $this->serviceExpecting(
            Neighborhood::class,
            '/data/wow/neighborhood-map/3',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $neighborhood->map(3));
    }

    /**
     * Checks that a neighborhood's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $neighborhood = $this->serviceExpecting(
            Neighborhood::class,
            '/data/wow/neighborhood-map/2/neighborhood/17902',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $neighborhood->get(2, 17902, Region::Eu));
    }

    /**
     * Checks that a neighborhood's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $neighborhood = $this->serviceExpecting(
            Neighborhood::class,
            '/data/wow/neighborhood-map/2/neighborhood/17902',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $neighborhood->get(2, 17902));
    }
}
