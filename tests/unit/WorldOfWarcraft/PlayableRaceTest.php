<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(PlayableRace::class)]
class PlayableRaceTest extends ServiceTestCase
{
    /**
     * Checks that the race index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $playableRace = $this->serviceExpecting(
            PlayableRace::class,
            '/data/wow/playable-race/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['races' => []]
        );

        $this->assertSame(['races' => []], $playableRace->index(Region::Eu));
    }

    /**
     * Checks that the race index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $playableRace = $this->serviceExpecting(
            PlayableRace::class,
            '/data/wow/playable-race/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['races' => []],
            Locale::EnUs
        );

        $this->assertSame(['races' => []], $playableRace->index());
    }

    /**
     * Checks that a race's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $playableRace = $this->serviceExpecting(
            PlayableRace::class,
            '/data/wow/playable-race/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $playableRace->get(3, Region::Eu));
    }

    /**
     * Checks that a race's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $playableRace = $this->serviceExpecting(
            PlayableRace::class,
            '/data/wow/playable-race/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $playableRace->get(3));
    }
}
