<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Mount::class)]
class MountTest extends ServiceTestCase
{
    /**
     * Checks that the mount index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['mounts' => []]
        );

        $this->assertSame(['mounts' => []], $mount->index(Region::Eu));
    }

    /**
     * Checks that the mount index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['mounts' => []],
            Locale::EnUs
        );

        $this->assertSame(['mounts' => []], $mount->index());
    }

    /**
     * Checks that a mount's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $mount->get(3, Region::Eu));
    }

    /**
     * Checks that a mount's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $mount->get(3));
    }

    /**
     * Checks that a character's mounts are fetched from the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/profile/wow/character/realm/character/collections/mounts',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['mounts' => []]
        );

        $this->assertSame(['mounts' => []], $mount->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that the locale is sent with the request when one is set.
     *
     * @return void
     */
    public function testForCharacterSendsLocale(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/profile/wow/character/realm/character/collections/mounts',
            ['namespace' => 'profile-eu', 'locale' => 'de_DE'],
            Region::Eu,
            ['mounts' => []],
            Locale::DeDe
        );

        $this->assertSame(['mounts' => []], $mount->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's mounts come from the US when no region is given.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/profile/wow/character/realm/character/collections/mounts',
            ['namespace' => 'profile-us'],
            Region::Us,
            ['mounts' => []]
        );

        $this->assertSame(['mounts' => []], $mount->forCharacter('character', 'realm'));
    }
}
