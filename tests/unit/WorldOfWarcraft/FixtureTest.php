<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Fixture::class)]
class FixtureTest extends ServiceTestCase
{
    /**
     * Checks that the fixture index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/fixture/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['fixtures' => []]
        );

        $this->assertSame(['fixtures' => []], $fixture->index(Region::Eu));
    }

    /**
     * Checks that the fixture index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/fixture/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['fixtures' => []],
            Locale::EnUs
        );

        $this->assertSame(['fixtures' => []], $fixture->index());
    }

    /**
     * Checks that a fixture's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/fixture/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $fixture->get(3, Region::Eu));
    }

    /**
     * Checks that a fixture's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/fixture/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $fixture->get(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/search/fixture',
            [
                'name.en_US' => 'Stucco',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $fixture->search(['name.en_US' => 'Stucco'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/search/fixture',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $fixture->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/search/fixture',
            [
                'name.en_US' => 'Stucco',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $fixture->searchAll(['name.en_US' => 'Stucco'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $fixture = $this->serviceExpecting(
            Fixture::class,
            '/data/wow/search/fixture',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($fixture->searchAll()));
    }
}
