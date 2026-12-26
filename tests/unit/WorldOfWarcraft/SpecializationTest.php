<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Specialization::class)]
class SpecializationTest extends ServiceTestCase
{
    /**
     * Checks that the specialization index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/data/wow/playable-specialization/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['character_specializations' => []]
        );

        $this->assertSame(['character_specializations' => []], $specialization->index(Region::Eu));
    }

    /**
     * Checks that the specialization index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/data/wow/playable-specialization/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['character_specializations' => []],
            Locale::EnUs
        );

        $this->assertSame(['character_specializations' => []], $specialization->index());
    }

    /**
     * Checks that a specialization's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/data/wow/playable-specialization/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $specialization->get(3, Region::Eu));
    }

    /**
     * Checks that a specialization's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/data/wow/playable-specialization/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $specialization->get(3));
    }

    /**
     * Checks that a specialization's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/data/wow/media/playable-specialization/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $specialization->media(3, Region::Eu));
    }

    /**
     * Checks that a specialization's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/data/wow/media/playable-specialization/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $specialization->media(3));
    }

    /**
     * Checks that a character's specializations request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/profile/wow/character/realm/character/specializations',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['specializations' => []]
        );

        $this->assertSame(['specializations' => []], $specialization->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's specializations request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/profile/wow/character/realm/character/specializations',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['specializations' => []],
            Locale::EnUs
        );

        $this->assertSame(['specializations' => []], $specialization->forCharacter('character', 'realm'));
    }
}
