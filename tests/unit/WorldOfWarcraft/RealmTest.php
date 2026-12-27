<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Realm::class)]
class RealmTest extends ServiceTestCase
{
    /**
     * Checks that the realm index is fetched from the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/realm/index',
            ['namespace' => 'dynamic-cn'],
            Region::Cn,
            ['realms' => []]
        );

        $this->assertSame(['realms' => []], $realm->index(Region::Cn));
    }

    /**
     * Checks that the locale is sent with the request when one is set.
     *
     * @return void
     */
    public function testIndexSendsLocale(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/realm/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['realms' => []],
            Locale::EnUs
        );

        $this->assertSame(['realms' => []], $realm->index(Region::Us));
    }

    /**
     * Checks that the realm index comes from the US when no region is given.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/realm/index',
            ['namespace' => 'dynamic-us'],
            Region::Us,
            ['realms' => []]
        );

        $this->assertSame(['realms' => []], $realm->index());
    }

    /**
     * Checks that a search sends its criteria, order and page to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/search/realm',
            [
                'timezone' => 'America/New_York',
                'namespace' => 'dynamic-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $realm->search(['timezone' => 'America/New_York'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/search/realm',
            ['namespace' => 'dynamic-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $realm->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/search/realm',
            [
                'timezone' => 'America/New_York',
                'id' => '[0,]',
                'namespace' => 'dynamic-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $realm->searchAll(['timezone' => 'America/New_York'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/search/realm',
            ['id' => '[0,]', 'namespace' => 'dynamic-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($realm->searchAll()));
    }
}
