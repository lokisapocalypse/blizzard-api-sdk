<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(FixtureHook::class)]
class FixtureHookTest extends ServiceTestCase
{
    /**
     * Checks that the fixture hook index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/fixture-hook/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['fixture_hooks' => []]
        );

        $this->assertSame(['fixture_hooks' => []], $hook->index(Region::Eu));
    }

    /**
     * Checks that the fixture hook index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/fixture-hook/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['fixture_hooks' => []],
            Locale::EnUs
        );

        $this->assertSame(['fixture_hooks' => []], $hook->index());
    }

    /**
     * Checks that a fixture hook's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/fixture-hook/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $hook->get(3, Region::Eu));
    }

    /**
     * Checks that a fixture hook's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/fixture-hook/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $hook->get(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/search/fixture-hook',
            [
                'id' => '[2000,3000]',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $hook->search(['id' => '[2000,3000]'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/search/fixture-hook',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $hook->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/search/fixture-hook',
            [
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $hook->searchAll([], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $hook = $this->serviceExpecting(
            FixtureHook::class,
            '/data/wow/search/fixture-hook',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($hook->searchAll()));
    }
}
