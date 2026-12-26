<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Pet::class)]
class PetTest extends ServiceTestCase
{
    /**
     * Checks that the pet index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['pets' => []]
        );

        $this->assertSame(['pets' => []], $pet->index(Region::Eu));
    }

    /**
     * Checks that the pet index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['pets' => []],
            Locale::EnUs
        );

        $this->assertSame(['pets' => []], $pet->index());
    }

    /**
     * Checks that a pet's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $pet->get(3, Region::Eu));
    }

    /**
     * Checks that a pet's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $pet->get(3));
    }

    /**
     * Checks that a pet's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/media/pet/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $pet->media(3, Region::Eu));
    }

    /**
     * Checks that a pet's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/media/pet/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $pet->media(3));
    }

    /**
     * Checks that the pet ability index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testAbilityIndex(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet-ability/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['abilities' => []]
        );

        $this->assertSame(['abilities' => []], $pet->abilityIndex(Region::Eu));
    }

    /**
     * Checks that the pet ability index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAbilityIndexDefaultsToUs(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet-ability/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['abilities' => []],
            Locale::EnUs
        );

        $this->assertSame(['abilities' => []], $pet->abilityIndex());
    }

    /**
     * Checks that a pet ability's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testAbility(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet-ability/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $pet->ability(3, Region::Eu));
    }

    /**
     * Checks that a pet ability's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAbilityDefaultsToUs(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/pet-ability/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $pet->ability(3));
    }

    /**
     * Checks that a pet ability's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testAbilityMedia(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/media/pet-ability/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $pet->abilityMedia(3, Region::Eu));
    }

    /**
     * Checks that a pet ability's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAbilityMediaDefaultsToUs(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/data/wow/media/pet-ability/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $pet->abilityMedia(3));
    }

    /**
     * Checks that a character's pets are fetched from the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/profile/wow/character/realm/character/collections/pets',
            ['namespace' => 'profile-kr'],
            Region::Kr,
            ['pets' => []]
        );

        $this->assertSame(['pets' => []], $pet->forCharacter('character', 'realm', Region::Kr));
    }

    /**
     * Checks that a character's pets come from the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $pet = $this->serviceExpecting(
            Pet::class,
            '/profile/wow/character/realm/character/collections/pets',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['pets' => []],
            Locale::EnUs
        );

        $this->assertSame(['pets' => []], $pet->forCharacter('character', 'realm'));
    }
}
