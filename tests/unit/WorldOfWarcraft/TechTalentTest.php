<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(TechTalent::class)]
class TechTalentTest extends ServiceTestCase
{
    /**
     * Checks that the tech talent index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['talents' => []]
        );

        $this->assertSame(['talents' => []], $talent->index(Region::Eu));
    }

    /**
     * Checks that the tech talent index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['talents' => []],
            Locale::EnUs
        );

        $this->assertSame(['talents' => []], $talent->index());
    }

    /**
     * Checks that a tech talent's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $talent->get(3, Region::Eu));
    }

    /**
     * Checks that a tech talent's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $talent->get(3));
    }

    /**
     * Checks that a tech talent's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/media/tech-talent/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $talent->media(3, Region::Eu));
    }

    /**
     * Checks that a tech talent's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/media/tech-talent/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $talent->media(3));
    }

    /**
     * Checks that the tech talent tree index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTreeIndex(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent-tree/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['talent_trees' => []]
        );

        $this->assertSame(['talent_trees' => []], $talent->treeIndex(Region::Eu));
    }

    /**
     * Checks that the tech talent tree index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTreeIndexDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent-tree/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['talent_trees' => []],
            Locale::EnUs
        );

        $this->assertSame(['talent_trees' => []], $talent->treeIndex());
    }

    /**
     * Checks that a tech talent tree's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTree(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent-tree/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['talents' => []]
        );

        $this->assertSame(['talents' => []], $talent->tree(3, Region::Eu));
    }

    /**
     * Checks that a tech talent tree's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTreeDefaultsToUs(): void
    {
        $talent = $this->serviceExpecting(
            TechTalent::class,
            '/data/wow/tech-talent-tree/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['talents' => []],
            Locale::EnUs
        );

        $this->assertSame(['talents' => []], $talent->tree(3));
    }
}
