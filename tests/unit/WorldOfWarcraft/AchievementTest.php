<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Achievement::class)]
class AchievementTest extends ServiceTestCase
{
    /**
     * Checks that the achievement index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['achievements' => []]
        );

        $this->assertSame(['achievements' => []], $achievement->index(Region::Eu));
    }

    /**
     * Checks that the achievement index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['achievements' => []],
            Locale::EnUs
        );

        $this->assertSame(['achievements' => []], $achievement->index());
    }

    /**
     * Checks that an achievement's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $achievement->get(3, Region::Eu));
    }

    /**
     * Checks that an achievement's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $achievement->get(3));
    }

    /**
     * Checks that an achievement's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/media/achievement/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $achievement->media(3, Region::Eu));
    }

    /**
     * Checks that an achievement's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/media/achievement/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $achievement->media(3));
    }

    /**
     * Checks that the achievement category index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testCategoryIndex(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement-category/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['categories' => []]
        );

        $this->assertSame(['categories' => []], $achievement->categoryIndex(Region::Eu));
    }

    /**
     * Checks that the achievement category index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCategoryIndexDefaultsToUs(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement-category/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['categories' => []], $achievement->categoryIndex());
    }

    /**
     * Checks that an achievement category's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testCategory(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement-category/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['achievements' => []]
        );

        $this->assertSame(['achievements' => []], $achievement->category(3, Region::Eu));
    }

    /**
     * Checks that an achievement category's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCategoryDefaultsToUs(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/data/wow/achievement-category/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['achievements' => []],
            Locale::EnUs
        );

        $this->assertSame(['achievements' => []], $achievement->category(3));
    }

    /**
     * Checks that a character's achievements request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/profile/wow/character/realm/character/achievements',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['achievements' => []]
        );

        $this->assertSame(['achievements' => []], $achievement->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's achievements request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/profile/wow/character/realm/character/achievements',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['achievements' => []],
            Locale::EnUs
        );

        $this->assertSame(['achievements' => []], $achievement->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's achievement statistics request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testStatisticsForCharacter(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/profile/wow/character/realm/character/achievements/statistics',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['categories' => []]
        );

        $this->assertSame(['categories' => []], $achievement->statisticsForCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's achievement statistics request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testStatisticsForCharacterDefaultsToUs(): void
    {
        $achievement = $this->serviceExpecting(
            Achievement::class,
            '/profile/wow/character/realm/character/achievements/statistics',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['categories' => []], $achievement->statisticsForCharacter('character', 'realm'));
    }
}
