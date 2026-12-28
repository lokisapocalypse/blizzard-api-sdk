<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Covenant::class)]
class CovenantTest extends ServiceTestCase
{
    /**
     * Checks that the covenant index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['covenants' => []]
        );

        $this->assertSame(['covenants' => []], $covenant->index(Region::Eu));
    }

    /**
     * Checks that the covenant index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['covenants' => []],
            Locale::EnUs
        );

        $this->assertSame(['covenants' => []], $covenant->index());
    }

    /**
     * Checks that a covenant's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $covenant->get(3, Region::Eu));
    }

    /**
     * Checks that a covenant's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $covenant->get(3));
    }

    /**
     * Checks that a covenant's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/media/covenant/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $covenant->media(3, Region::Eu));
    }

    /**
     * Checks that a covenant's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/media/covenant/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $covenant->media(3));
    }

    /**
     * Checks that the conduit index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testConduitIndex(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/conduit/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['conduits' => []]
        );

        $this->assertSame(['conduits' => []], $covenant->conduitIndex(Region::Eu));
    }

    /**
     * Checks that the conduit index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testConduitIndexDefaultsToUs(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/conduit/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['conduits' => []],
            Locale::EnUs
        );

        $this->assertSame(['conduits' => []], $covenant->conduitIndex());
    }

    /**
     * Checks that a conduit's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testConduit(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/conduit/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $covenant->conduit(3, Region::Eu));
    }

    /**
     * Checks that a conduit's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testConduitDefaultsToUs(): void
    {
        $covenant = $this->serviceExpecting(
            Covenant::class,
            '/data/wow/covenant/conduit/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $covenant->conduit(3));
    }
}
