<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Encounter::class)]
class EncounterTest extends ServiceTestCase
{
    /**
     * Checks that a character's encounter index request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['raids' => []]
        );

        $this->assertSame(['raids' => []], $encounter->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's encounter index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['raids' => []],
            Locale::EnUs
        );

        $this->assertSame(['raids' => []], $encounter->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's dungeon encounters request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testDungeonsForCharacter(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/dungeons',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['expansions' => []]
        );

        $this->assertSame(['expansions' => []], $encounter->dungeonsForCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's dungeon encounters request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testDungeonsForCharacterDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/dungeons',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['expansions' => []],
            Locale::EnUs
        );

        $this->assertSame(['expansions' => []], $encounter->dungeonsForCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's raid encounters request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testRaidsForCharacter(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/raids',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['expansions' => []]
        );

        $this->assertSame(['expansions' => []], $encounter->raidsForCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's raid encounters request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRaidsForCharacterDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/raids',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['expansions' => []],
            Locale::EnUs
        );

        $this->assertSame(['expansions' => []], $encounter->raidsForCharacter('character', 'realm'));
    }

    /**
     * Checks that the encounter index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/journal-encounter/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['encounters' => []]
        );

        $this->assertSame(['encounters' => []], $encounter->index(Region::Eu));
    }

    /**
     * Checks that the encounter index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/journal-encounter/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['encounters' => []],
            Locale::EnUs
        );

        $this->assertSame(['encounters' => []], $encounter->index());
    }

    /**
     * Checks that an encounter's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/journal-encounter/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $encounter->get(3, Region::Eu));
    }

    /**
     * Checks that an encounter's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/journal-encounter/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $encounter->get(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/search/journal-encounter',
            [
                'name.en_US' => 'Ragnaros',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $encounter->search(['name.en_US' => 'Ragnaros'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/search/journal-encounter',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $encounter->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/search/journal-encounter',
            [
                'name.en_US' => 'Ragnaros',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $encounter->searchAll(['name.en_US' => 'Ragnaros'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/data/wow/search/journal-encounter',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($encounter->searchAll()));
    }
}
