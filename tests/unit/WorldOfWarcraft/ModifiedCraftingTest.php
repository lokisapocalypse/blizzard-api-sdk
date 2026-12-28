<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ModifiedCrafting::class)]
class ModifiedCraftingTest extends ServiceTestCase
{
    /**
     * Checks that the modified crafting index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['categories' => []]
        );

        $this->assertSame(['categories' => []], $modifiedCrafting->index(Region::Eu));
    }

    /**
     * Checks that the modified crafting index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['categories' => []], $modifiedCrafting->index());
    }

    /**
     * Checks that the modified crafting category index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testCategoryIndex(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/category/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['categories' => []]
        );

        $this->assertSame(['categories' => []], $modifiedCrafting->categoryIndex(Region::Eu));
    }

    /**
     * Checks that the modified crafting category index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCategoryIndexDefaultsToUs(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/category/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['categories' => []], $modifiedCrafting->categoryIndex());
    }

    /**
     * Checks that a modified crafting category's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testCategory(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/category/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $modifiedCrafting->category(3, Region::Eu));
    }

    /**
     * Checks that a modified crafting category's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCategoryDefaultsToUs(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/category/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $modifiedCrafting->category(3));
    }

    /**
     * Checks that the reagent slot type index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testReagentSlotTypeIndex(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/reagent-slot-type/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['slot_types' => []]
        );

        $this->assertSame(['slot_types' => []], $modifiedCrafting->reagentSlotTypeIndex(Region::Eu));
    }

    /**
     * Checks that the reagent slot type index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testReagentSlotTypeIndexDefaultsToUs(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/reagent-slot-type/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['slot_types' => []],
            Locale::EnUs
        );

        $this->assertSame(['slot_types' => []], $modifiedCrafting->reagentSlotTypeIndex());
    }

    /**
     * Checks that a reagent slot type's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testReagentSlotType(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/reagent-slot-type/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['compatible_categories' => []]
        );

        $this->assertSame(['compatible_categories' => []], $modifiedCrafting->reagentSlotType(3, Region::Eu));
    }

    /**
     * Checks that a reagent slot type's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testReagentSlotTypeDefaultsToUs(): void
    {
        $modifiedCrafting = $this->serviceExpecting(
            ModifiedCrafting::class,
            '/data/wow/modified-crafting/reagent-slot-type/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['compatible_categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['compatible_categories' => []], $modifiedCrafting->reagentSlotType(3));
    }
}
