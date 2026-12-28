<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Soulbind::class)]
class SoulbindTest extends ServiceTestCase
{
    /**
     * Checks that a character's soulbinds request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/profile/wow/character/realm/character/soulbinds',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['soulbinds' => []]
        );

        $this->assertSame(['soulbinds' => []], $soulbind->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's soulbinds request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/profile/wow/character/realm/character/soulbinds',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['soulbinds' => []],
            Locale::EnUs
        );

        $this->assertSame(['soulbinds' => []], $soulbind->forCharacter('character', 'realm'));
    }

    /**
     * Checks that the soulbind index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/data/wow/covenant/soulbind/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['soulbinds' => []]
        );

        $this->assertSame(['soulbinds' => []], $soulbind->index(Region::Eu));
    }

    /**
     * Checks that the soulbind index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/data/wow/covenant/soulbind/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['soulbinds' => []],
            Locale::EnUs
        );

        $this->assertSame(['soulbinds' => []], $soulbind->index());
    }

    /**
     * Checks that a soulbind's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/data/wow/covenant/soulbind/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $soulbind->get(3, Region::Eu));
    }

    /**
     * Checks that a soulbind's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/data/wow/covenant/soulbind/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $soulbind->get(3));
    }
}
