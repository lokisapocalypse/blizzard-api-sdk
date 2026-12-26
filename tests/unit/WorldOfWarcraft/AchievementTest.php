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
