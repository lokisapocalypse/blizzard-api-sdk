<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Title::class)]
class TitleTest extends ServiceTestCase
{
    /**
     * Checks that the title index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/data/wow/title/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['titles' => []]
        );

        $this->assertSame(['titles' => []], $title->index(Region::Eu));
    }

    /**
     * Checks that the title index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/data/wow/title/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['titles' => []],
            Locale::EnUs
        );

        $this->assertSame(['titles' => []], $title->index());
    }

    /**
     * Checks that a title's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/data/wow/title/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $title->get(3, Region::Eu));
    }

    /**
     * Checks that a title's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/data/wow/title/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $title->get(3));
    }

    /**
     * Checks that a character's titles request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/profile/wow/character/realm/character/titles',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['titles' => []]
        );

        $this->assertSame(['titles' => []], $title->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's titles request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/profile/wow/character/realm/character/titles',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['titles' => []],
            Locale::EnUs
        );

        $this->assertSame(['titles' => []], $title->forCharacter('character', 'realm'));
    }
}
