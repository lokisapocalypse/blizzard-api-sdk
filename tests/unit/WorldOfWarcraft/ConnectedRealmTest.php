<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ConnectedRealm::class)]
class ConnectedRealmTest extends ServiceTestCase
{
    /**
     * Checks that the connected realm index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/connected-realm/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['connected_realms' => []]
        );

        $this->assertSame(['connected_realms' => []], $connectedRealm->index(Region::Eu));
    }

    /**
     * Checks that the connected realm index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/connected-realm/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['connected_realms' => []],
            Locale::EnUs
        );

        $this->assertSame(['connected_realms' => []], $connectedRealm->index());
    }

    /**
     * Checks that a connected realm's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/connected-realm/11',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['realms' => []]
        );

        $this->assertSame(['realms' => []], $connectedRealm->get(11, Region::Eu));
    }

    /**
     * Checks that a connected realm's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/connected-realm/11',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['realms' => []],
            Locale::EnUs
        );

        $this->assertSame(['realms' => []], $connectedRealm->get(11));
    }

    /**
     * Checks that a search sends its criteria, order and page to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/search/connected-realm',
            [
                'status.type' => 'UP',
                'namespace' => 'dynamic-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $connectedRealm->search(['status.type' => 'UP'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/search/connected-realm',
            ['namespace' => 'dynamic-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $connectedRealm->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/search/connected-realm',
            [
                'status.type' => 'UP',
                'id' => '[0,]',
                'namespace' => 'dynamic-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $connectedRealm->searchAll(['status.type' => 'UP'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $connectedRealm = $this->serviceExpecting(
            ConnectedRealm::class,
            '/data/wow/search/connected-realm',
            ['id' => '[0,]', 'namespace' => 'dynamic-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($connectedRealm->searchAll()));
    }
}
