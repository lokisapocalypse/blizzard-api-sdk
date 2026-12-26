<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Heirloom::class)]
class HeirloomTest extends ServiceTestCase
{
    /**
     * Checks that the heirloom index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $heirloom = $this->serviceExpecting(
            Heirloom::class,
            '/data/wow/heirloom/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['heirlooms' => []]
        );

        $this->assertSame(['heirlooms' => []], $heirloom->index(Region::Eu));
    }

    /**
     * Checks that the heirloom index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $heirloom = $this->serviceExpecting(
            Heirloom::class,
            '/data/wow/heirloom/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['heirlooms' => []],
            Locale::EnUs
        );

        $this->assertSame(['heirlooms' => []], $heirloom->index());
    }

    /**
     * Checks that an heirloom's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $heirloom = $this->serviceExpecting(
            Heirloom::class,
            '/data/wow/heirloom/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['item' => []]
        );

        $this->assertSame(['item' => []], $heirloom->get(3, Region::Eu));
    }

    /**
     * Checks that an heirloom's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $heirloom = $this->serviceExpecting(
            Heirloom::class,
            '/data/wow/heirloom/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['item' => []],
            Locale::EnUs
        );

        $this->assertSame(['item' => []], $heirloom->get(3));
    }

    /**
     * Checks that a character's heirloom collection request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $heirloom = $this->serviceExpecting(
            Heirloom::class,
            '/profile/wow/character/realm/character/collections/heirlooms',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['heirlooms' => []]
        );

        $this->assertSame(['heirlooms' => []], $heirloom->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's heirloom collection request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $heirloom = $this->serviceExpecting(
            Heirloom::class,
            '/profile/wow/character/realm/character/collections/heirlooms',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['heirlooms' => []],
            Locale::EnUs
        );

        $this->assertSame(['heirlooms' => []], $heirloom->forCharacter('character', 'realm'));
    }
}
