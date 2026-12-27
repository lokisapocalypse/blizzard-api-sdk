<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Spell::class)]
class SpellTest extends ServiceTestCase
{
    /**
     * Checks that a spell's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/spell/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $spell->get(3, Region::Eu));
    }

    /**
     * Checks that a spell's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/spell/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $spell->get(3));
    }

    /**
     * Checks that a spell's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/media/spell/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $spell->media(3, Region::Eu));
    }

    /**
     * Checks that a spell's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/media/spell/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $spell->media(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/search/spell',
            [
                'name.en_US' => 'Fireball',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $spell->search(['name.en_US' => 'Fireball'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/search/spell',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $spell->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/search/spell',
            [
                'name.en_US' => 'Fireball',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $spell->searchAll(['name.en_US' => 'Fireball'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $spell = $this->serviceExpecting(
            Spell::class,
            '/data/wow/search/spell',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($spell->searchAll()));
    }
}
