<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ItemAppearance::class)]
class ItemAppearanceTest extends ServiceTestCase
{
    /**
     * Checks that an item appearance's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['items' => []]
        );

        $this->assertSame(['items' => []], $appearance->get(3, Region::Eu));
    }

    /**
     * Checks that an item appearance's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['items' => []],
            Locale::EnUs
        );

        $this->assertSame(['items' => []], $appearance->get(3));
    }

    /**
     * Checks that the item appearance set index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSetIndex(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/set/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['appearance_sets' => []]
        );

        $this->assertSame(['appearance_sets' => []], $appearance->setIndex(Region::Eu));
    }

    /**
     * Checks that the item appearance set index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSetIndexDefaultsToUs(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/set/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['appearance_sets' => []],
            Locale::EnUs
        );

        $this->assertSame(['appearance_sets' => []], $appearance->setIndex());
    }

    /**
     * Checks that an item appearance set's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSet(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/set/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['appearances' => []]
        );

        $this->assertSame(['appearances' => []], $appearance->set(3, Region::Eu));
    }

    /**
     * Checks that an item appearance set's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSetDefaultsToUs(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/set/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['appearances' => []],
            Locale::EnUs
        );

        $this->assertSame(['appearances' => []], $appearance->set(3));
    }

    /**
     * Checks that the item appearance slot index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSlotIndex(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/slot/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['slots' => []]
        );

        $this->assertSame(['slots' => []], $appearance->slotIndex(Region::Eu));
    }

    /**
     * Checks that the item appearance slot index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSlotIndexDefaultsToUs(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/slot/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['slots' => []],
            Locale::EnUs
        );

        $this->assertSame(['slots' => []], $appearance->slotIndex());
    }

    /**
     * Checks that an item appearance slot's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSlot(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/slot/PROFESSION_TOOL',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['appearances' => []]
        );

        $this->assertSame(['appearances' => []], $appearance->slot('profession_tool', Region::Eu));
    }

    /**
     * Checks that an item appearance slot's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSlotDefaultsToUs(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/item-appearance/slot/PROFESSION_TOOL',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['appearances' => []],
            Locale::EnUs
        );

        $this->assertSame(['appearances' => []], $appearance->slot('profession_tool'));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/search/item-appearance',
            [
                'slot.type' => 'HEAD',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $appearance->search(['slot.type' => 'HEAD'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/search/item-appearance',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $appearance->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/search/item-appearance',
            [
                'slot.type' => 'HEAD',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $appearance->searchAll(['slot.type' => 'HEAD'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $appearance = $this->serviceExpecting(
            ItemAppearance::class,
            '/data/wow/search/item-appearance',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($appearance->searchAll()));
    }
}
