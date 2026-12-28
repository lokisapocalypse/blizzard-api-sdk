<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Item::class)]
class ItemTest extends ServiceTestCase
{
    /**
     * Checks that an item is fetched by id from the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item/19019',
            ['namespace' => 'static-kr'],
            Region::Kr,
            ['id' => 19019]
        );

        $this->assertSame(['id' => 19019], $item->get(19019, Region::Kr));
    }

    /**
     * Checks that an item comes from the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item/19019',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => 19019],
            Locale::EnUs
        );

        $this->assertSame(['id' => 19019], $item->get(19019));
    }

    /**
     * Checks that a typed item makes the same request as get(), and keeps the whole response.
     *
     * @return void
     */
    public function testGetTyped(): void
    {
        $response = [
            'id' => 159,
            'name' => 'Refreshing Spring Water',
            'quality' => ['type' => 'COMMON', 'name' => 'Common'],
            'level' => 5,
            'required_level' => 1,
            'item_class' => ['id' => 0, 'name' => 'Consumable'],
            'item_subclass' => ['id' => 0, 'name' => 'Consumable'],
            'inventory_type' => ['type' => 'NON_EQUIP', 'name' => 'Non-equippable'],
            'purchase_price' => 25,
            'purchase_quantity' => 5,
            'sell_price' => 1,
            'max_count' => 0,
            'is_equippable' => false,
            'is_stackable' => true,
        ];
        $service = $this->serviceExpecting(
            Item::class,
            '/data/wow/item/159',
            ['namespace' => 'static-eu', 'locale' => 'en_US'],
            Region::Eu,
            $response,
            Locale::EnUs
        );

        $item = $service->getTyped(159, Region::Eu);

        $this->assertSame(5, $item->purchaseQuantity);
        $this->assertSame($response, $item->raw());
    }

    /**
     * Checks that an item's icon is fetched from the item media endpoint of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/media/item/19019',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $item->media(19019, Region::Eu));
    }

    /**
     * Checks that an item's icon comes from the US when no region is given.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/media/item/19019',
            ['namespace' => 'static-us'],
            Region::Us,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $item->media(19019));
    }

    /**
     * Checks that the item class index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testClassIndex(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-class/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['item_classes' => []]
        );

        $this->assertSame(['item_classes' => []], $item->classIndex(Region::Eu));
    }

    /**
     * Checks that the item class index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testClassIndexDefaultsToUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-class/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['item_classes' => []],
            Locale::EnUs
        );

        $this->assertSame(['item_classes' => []], $item->classIndex());
    }

    /**
     * Checks that an item class's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testClass(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-class/2',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['item_subclasses' => []]
        );

        $this->assertSame(['item_subclasses' => []], $item->class(2, Region::Eu));
    }

    /**
     * Checks that an item class's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testClassDefaultsToUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-class/2',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['item_subclasses' => []],
            Locale::EnUs
        );

        $this->assertSame(['item_subclasses' => []], $item->class(2));
    }

    /**
     * Checks that an item subclass's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSubclass(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-class/2/item-subclass/7',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['display_name' => []]
        );

        $this->assertSame(['display_name' => []], $item->subclass(2, 7, Region::Eu));
    }

    /**
     * Checks that an item subclass's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSubclassDefaultsToUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-class/2/item-subclass/7',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['display_name' => []],
            Locale::EnUs
        );

        $this->assertSame(['display_name' => []], $item->subclass(2, 7));
    }

    /**
     * Checks that the item set index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSetIndex(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-set/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['item_sets' => []]
        );

        $this->assertSame(['item_sets' => []], $item->setIndex(Region::Eu));
    }

    /**
     * Checks that the item set index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSetIndexDefaultsToUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-set/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['item_sets' => []],
            Locale::EnUs
        );

        $this->assertSame(['item_sets' => []], $item->setIndex());
    }

    /**
     * Checks that an item set's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSet(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-set/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['items' => []]
        );

        $this->assertSame(['items' => []], $item->set(3, Region::Eu));
    }

    /**
     * Checks that an item set's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSetDefaultsToUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/item-set/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['items' => []],
            Locale::EnUs
        );

        $this->assertSame(['items' => []], $item->set(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/search/item',
            [
                'name.en_US' => 'Garrosh',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $item->search(['name.en_US' => 'Garrosh'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/search/item',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $item->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/search/item',
            [
                'name.en_US' => 'Garrosh',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $item->searchAll(['name.en_US' => 'Garrosh'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $item = $this->serviceExpecting(
            Item::class,
            '/data/wow/search/item',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($item->searchAll()));
    }
}
