<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Decor::class)]
class DecorTest extends ServiceTestCase
{
    /**
     * Checks that the decor index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/decor/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['decor_items' => []]
        );

        $this->assertSame(['decor_items' => []], $decor->index(Region::Eu));
    }

    /**
     * Checks that the decor index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/decor/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['decor_items' => []],
            Locale::EnUs
        );

        $this->assertSame(['decor_items' => []], $decor->index());
    }

    /**
     * Checks that a piece of decor's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/decor/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $decor->get(3, Region::Eu));
    }

    /**
     * Checks that a piece of decor's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/decor/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $decor->get(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/search/decor',
            [
                'name.en_US' => 'Fireplace',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $decor->search(['name.en_US' => 'Fireplace'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/search/decor',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $decor->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/search/decor',
            [
                'name.en_US' => 'Fireplace',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $decor->searchAll(['name.en_US' => 'Fireplace'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/data/wow/search/decor',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($decor->searchAll()));
    }

    /**
     * Checks that a character's decor collection request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/profile/wow/character/realm/character/collections/decor',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['decor_collected' => []]
        );

        $this->assertSame(['decor_collected' => []], $decor->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's decor collection request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/profile/wow/character/realm/character/collections/decor',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['decor_collected' => []],
            Locale::EnUs
        );

        $this->assertSame(['decor_collected' => []], $decor->forCharacter('character', 'realm'));
    }
}
