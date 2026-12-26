<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Creature::class)]
class CreatureTest extends ServiceTestCase
{
    /**
     * Checks that a creature's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $creature->get(3, Region::Eu));
    }

    /**
     * Checks that a creature's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $creature->get(3));
    }

    /**
     * Checks that a creature display's image request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testDisplayMedia(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-display/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $creature->displayMedia(3, Region::Eu));
    }

    /**
     * Checks that a creature display's image request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testDisplayMediaDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-display/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $creature->displayMedia(3));
    }

    /**
     * Checks that the creature family index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testFamilyIndex(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['creature_families' => []]
        );

        $this->assertSame(['creature_families' => []], $creature->familyIndex(Region::Eu));
    }

    /**
     * Checks that the creature family index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testFamilyIndexDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['creature_families' => []],
            Locale::EnUs
        );

        $this->assertSame(['creature_families' => []], $creature->familyIndex());
    }

    /**
     * Checks that a creature family's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testFamily(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $creature->family(3, Region::Eu));
    }

    /**
     * Checks that a creature family's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testFamilyDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-family/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $creature->family(3));
    }

    /**
     * Checks that a creature family's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testFamilyMedia(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-family/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $creature->familyMedia(3, Region::Eu));
    }

    /**
     * Checks that a creature family's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testFamilyMediaDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/media/creature-family/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $creature->familyMedia(3));
    }

    /**
     * Checks that the creature type index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTypeIndex(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['creature_types' => []]
        );

        $this->assertSame(['creature_types' => []], $creature->typeIndex(Region::Eu));
    }

    /**
     * Checks that the creature type index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTypeIndexDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['creature_types' => []],
            Locale::EnUs
        );

        $this->assertSame(['creature_types' => []], $creature->typeIndex());
    }

    /**
     * Checks that a creature type's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testType(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $creature->type(3, Region::Eu));
    }

    /**
     * Checks that a creature type's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTypeDefaultsToUs(): void
    {
        $creature = $this->serviceExpecting(
            Creature::class,
            '/data/wow/creature-type/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $creature->type(3));
    }
}
