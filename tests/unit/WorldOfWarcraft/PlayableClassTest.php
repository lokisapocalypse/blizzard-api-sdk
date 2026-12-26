<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(PlayableClass::class)]
class PlayableClassTest extends ServiceTestCase
{
    /**
     * Checks that the class index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/playable-class/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['classes' => []]
        );

        $this->assertSame(['classes' => []], $playableClass->index(Region::Eu));
    }

    /**
     * Checks that the class index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/playable-class/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['classes' => []],
            Locale::EnUs
        );

        $this->assertSame(['classes' => []], $playableClass->index());
    }

    /**
     * Checks that a class's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/playable-class/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $playableClass->get(3, Region::Eu));
    }

    /**
     * Checks that a class's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/playable-class/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $playableClass->get(3));
    }

    /**
     * Checks that a class's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/media/playable-class/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $playableClass->media(3, Region::Eu));
    }

    /**
     * Checks that a class's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/media/playable-class/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $playableClass->media(3));
    }

    /**
     * Checks that a class's PvP talent slots request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testPvpTalentSlots(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/playable-class/3/pvp-talent-slots',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['talent_slots' => []]
        );

        $this->assertSame(['talent_slots' => []], $playableClass->pvpTalentSlots(3, Region::Eu));
    }

    /**
     * Checks that a class's PvP talent slots request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testPvpTalentSlotsDefaultsToUs(): void
    {
        $playableClass = $this->serviceExpecting(
            PlayableClass::class,
            '/data/wow/playable-class/3/pvp-talent-slots',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['talent_slots' => []],
            Locale::EnUs
        );

        $this->assertSame(['talent_slots' => []], $playableClass->pvpTalentSlots(3));
    }
}
