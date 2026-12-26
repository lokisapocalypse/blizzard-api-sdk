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
}
