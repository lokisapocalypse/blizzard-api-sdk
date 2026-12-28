<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Profession::class)]
class ProfessionTest extends ServiceTestCase
{
    /**
     * Checks that a character's professions request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/profile/wow/character/realm/character/professions',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['primaries' => []]
        );

        $this->assertSame(['primaries' => []], $profession->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's professions request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/profile/wow/character/realm/character/professions',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['primaries' => []],
            Locale::EnUs
        );

        $this->assertSame(['primaries' => []], $profession->forCharacter('character', 'realm'));
    }

    /**
     * Checks that the profession index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/profession/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['professions' => []]
        );

        $this->assertSame(['professions' => []], $profession->index(Region::Eu));
    }

    /**
     * Checks that the profession index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/profession/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['professions' => []],
            Locale::EnUs
        );

        $this->assertSame(['professions' => []], $profession->index());
    }

    /**
     * Checks that a profession's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/profession/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $profession->get(3, Region::Eu));
    }

    /**
     * Checks that a profession's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/profession/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $profession->get(3));
    }

    /**
     * Checks that a profession's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/media/profession/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $profession->media(3, Region::Eu));
    }

    /**
     * Checks that a profession's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/media/profession/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $profession->media(3));
    }

    /**
     * Checks that a skill tier's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testSkillTier(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/profession/3/skill-tier/4',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['categories' => []]
        );

        $this->assertSame(['categories' => []], $profession->skillTier(3, 4, Region::Eu));
    }

    /**
     * Checks that a skill tier's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSkillTierDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/profession/3/skill-tier/4',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['categories' => []], $profession->skillTier(3, 4));
    }

    /**
     * Checks that a recipe's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testRecipe(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/recipe/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $profession->recipe(3, Region::Eu));
    }

    /**
     * Checks that a recipe's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRecipeDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/recipe/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $profession->recipe(3));
    }

    /**
     * Checks that a recipe's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testRecipeMedia(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/media/recipe/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $profession->recipeMedia(3, Region::Eu));
    }

    /**
     * Checks that a recipe's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRecipeMediaDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/data/wow/media/recipe/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $profession->recipeMedia(3));
    }
}
