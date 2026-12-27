<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Creature::class)]
class CreatureTest extends ServiceTestCase
{
    /**
     * Checks that a creature's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $creature->get(3, Region::Eu));
    }

    /**
     * Checks that a creature's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $creature->get(3));
    }

    /**
     * Checks that a creature display's image request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testDisplayMedia(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-display/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $creature->displayMedia(3, Region::Eu));
    }

    /**
     * Checks that a creature display's image request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testDisplayMediaDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-display/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $creature->displayMedia(3));
    }

    /**
     * Checks that the creature family index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testFamilyIndex(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['creature_families' => []]
        );

        $this->assertSame(['creature_families' => []], $creature->familyIndex(Region::Eu));
    }

    /**
     * Checks that the creature family index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testFamilyIndexDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['creature_families' => []],
            Locale::EnUs
        );

        $this->assertSame(['creature_families' => []], $creature->familyIndex());
    }

    /**
     * Checks that a creature family's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testFamily(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $creature->family(3, Region::Eu));
    }

    /**
     * Checks that a creature family's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testFamilyDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $creature->family(3));
    }

    /**
     * Checks that a creature family's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testFamilyMedia(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-family/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $creature->familyMedia(3, Region::Eu));
    }

    /**
     * Checks that a creature family's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testFamilyMediaDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-family/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $creature->familyMedia(3));
    }

    /**
     * Checks that the creature type index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTypeIndex(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['creature_types' => []]
        );

        $this->assertSame(['creature_types' => []], $creature->typeIndex(Region::Eu));
    }

    /**
     * Checks that the creature type index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTypeIndexDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['creature_types' => []],
            Locale::EnUs
        );

        $this->assertSame(['creature_types' => []], $creature->typeIndex());
    }

    /**
     * Checks that a creature type's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testType(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $creature->type(3, Region::Eu));
    }

    /**
     * Checks that a creature type's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTypeDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $creature->type(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/search/creature',
            [
                'name.en_US' => 'Dragon',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $creature->search(['name.en_US' => 'Dragon'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/search/creature',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $creature->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/search/creature',
            [
                'name.en_US' => 'Dragon',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $creature->searchAll(['name.en_US' => 'Dragon'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/search/creature',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($creature->searchAll()));
    }
}
