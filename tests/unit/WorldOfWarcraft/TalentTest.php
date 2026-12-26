<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Talent::class)]
class TalentTest extends ServiceTestCase
{
    /**
     * Checks that the talent index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['talents' => []]
        );

        $this->assertSame(['talents' => []], $talent->index(Region::Eu));
    }

    /**
     * Checks that the talent index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['talents' => []],
            Locale::EnUs
        );

        $this->assertSame(['talents' => []], $talent->index());
    }

    /**
     * Checks that a talent's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['spell' => []]
        );

        $this->assertSame(['spell' => []], $talent->get(3, Region::Eu));
    }

    /**
     * Checks that a talent's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['spell' => []],
            Locale::EnUs
        );

        $this->assertSame(['spell' => []], $talent->get(3));
    }

    /**
     * Checks that the PvP talent index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testPvpIndex(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/pvp-talent/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['pvp_talents' => []]
        );

        $this->assertSame(['pvp_talents' => []], $talent->pvpIndex(Region::Eu));
    }

    /**
     * Checks that the PvP talent index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testPvpIndexDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/pvp-talent/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['pvp_talents' => []],
            Locale::EnUs
        );

        $this->assertSame(['pvp_talents' => []], $talent->pvpIndex());
    }

    /**
     * Checks that a PvP talent's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testPvp(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/pvp-talent/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['spell' => []]
        );

        $this->assertSame(['spell' => []], $talent->pvp(3, Region::Eu));
    }

    /**
     * Checks that a PvP talent's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testPvpDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/pvp-talent/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['spell' => []],
            Locale::EnUs
        );

        $this->assertSame(['spell' => []], $talent->pvp(3));
    }

    /**
     * Checks that the talent tree index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTreeIndex(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent-tree/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['spec_talent_trees' => []]
        );

        $this->assertSame(['spec_talent_trees' => []], $talent->treeIndex(Region::Eu));
    }

    /**
     * Checks that the talent tree index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTreeIndexDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent-tree/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['spec_talent_trees' => []],
            Locale::EnUs
        );

        $this->assertSame(['spec_talent_trees' => []], $talent->treeIndex());
    }

    /**
     * Checks that a talent tree's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTree(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent-tree/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['talent_nodes' => []]
        );

        $this->assertSame(['talent_nodes' => []], $talent->tree(3, Region::Eu));
    }

    /**
     * Checks that a talent tree's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTreeDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent-tree/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['talent_nodes' => []],
            Locale::EnUs
        );

        $this->assertSame(['talent_nodes' => []], $talent->tree(3));
    }

    /**
     * Checks that a specialization's talent tree request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTreeForSpecialization(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent-tree/3/playable-specialization/265',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['spec_talent_nodes' => []]
        );

        $this->assertSame(['spec_talent_nodes' => []], $talent->treeForSpecialization(3, 265, Region::Eu));
    }

    /**
     * Checks that a specialization's talent tree request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTreeForSpecializationDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            Talent::class,
            '/data/wow/talent-tree/3/playable-specialization/265',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['spec_talent_nodes' => []],
            Locale::EnUs
        );

        $this->assertSame(['spec_talent_nodes' => []], $talent->treeForSpecialization(3, 265));
    }
}
