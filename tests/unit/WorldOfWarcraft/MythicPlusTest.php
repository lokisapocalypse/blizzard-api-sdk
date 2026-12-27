<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(MythicPlus::class)]
class MythicPlusTest extends ServiceTestCase
{
    /**
     * Checks that a character's keystone profile is fetched from the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/profile/wow/character/realm/character/mythic-keystone-profile',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['current_period' => []]
        );

        $this->assertSame(
            ['current_period' => []],
            $mythicPlus->forCharacter('character', 'realm', Region::Eu)
        );
    }

    /**
     * Checks that a keystone profile comes from the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/profile/wow/character/realm/character/mythic-keystone-profile',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['current_period' => []],
            Locale::EnUs
        );

        $this->assertSame(['current_period' => []], $mythicPlus->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's Mythic+ season request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testSeasonForCharacter(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/profile/wow/character/realm/character/mythic-keystone-profile/season/13',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['best_runs' => []]
        );

        $this->assertSame(['best_runs' => []], $mythicPlus->seasonForCharacter('character', 'realm', 13, Region::Eu));
    }

    /**
     * Checks that a character's Mythic+ season request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSeasonForCharacterDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/profile/wow/character/realm/character/mythic-keystone-profile/season/13',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['best_runs' => []],
            Locale::EnUs
        );

        $this->assertSame(['best_runs' => []], $mythicPlus->seasonForCharacter('character', 'realm', 13));
    }

    /**
     * Checks that the Mythic+ index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['dungeons' => []]
        );

        $this->assertSame(['dungeons' => []], $mythicPlus->index(Region::Eu));
    }

    /**
     * Checks that the Mythic+ index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['dungeons' => []],
            Locale::EnUs
        );

        $this->assertSame(['dungeons' => []], $mythicPlus->index());
    }

    /**
     * Checks that the affix index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testAffixIndex(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/keystone-affix/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['affixes' => []]
        );

        $this->assertSame(['affixes' => []], $mythicPlus->affixIndex(Region::Eu));
    }

    /**
     * Checks that the affix index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAffixIndexDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/keystone-affix/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['affixes' => []],
            Locale::EnUs
        );

        $this->assertSame(['affixes' => []], $mythicPlus->affixIndex());
    }

    /**
     * Checks that an affix's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testAffix(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/keystone-affix/9',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['description' => []]
        );

        $this->assertSame(['description' => []], $mythicPlus->affix(9, Region::Eu));
    }

    /**
     * Checks that an affix's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAffixDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/keystone-affix/9',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['description' => []],
            Locale::EnUs
        );

        $this->assertSame(['description' => []], $mythicPlus->affix(9));
    }

    /**
     * Checks that an affix's media request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testAffixMedia(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/media/keystone-affix/9',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $mythicPlus->affixMedia(9, Region::Eu));
    }

    /**
     * Checks that an affix's media request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAffixMediaDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/media/keystone-affix/9',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $mythicPlus->affixMedia(9));
    }

    /**
     * Checks that the dungeon index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testDungeonIndex(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/dungeon/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['dungeons' => []]
        );

        $this->assertSame(['dungeons' => []], $mythicPlus->dungeonIndex(Region::Eu));
    }

    /**
     * Checks that the dungeon index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testDungeonIndexDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/dungeon/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['dungeons' => []],
            Locale::EnUs
        );

        $this->assertSame(['dungeons' => []], $mythicPlus->dungeonIndex());
    }

    /**
     * Checks that a dungeon's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testDungeon(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/dungeon/353',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['keystone_upgrades' => []]
        );

        $this->assertSame(['keystone_upgrades' => []], $mythicPlus->dungeon(353, Region::Eu));
    }

    /**
     * Checks that a dungeon's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testDungeonDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/dungeon/353',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['keystone_upgrades' => []],
            Locale::EnUs
        );

        $this->assertSame(['keystone_upgrades' => []], $mythicPlus->dungeon(353));
    }

    /**
     * Checks that the period index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testPeriodIndex(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/period/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['periods' => []]
        );

        $this->assertSame(['periods' => []], $mythicPlus->periodIndex(Region::Eu));
    }

    /**
     * Checks that the period index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testPeriodIndexDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/period/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['periods' => []],
            Locale::EnUs
        );

        $this->assertSame(['periods' => []], $mythicPlus->periodIndex());
    }

    /**
     * Checks that a period's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testPeriod(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/period/641',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['start_timestamp' => []]
        );

        $this->assertSame(['start_timestamp' => []], $mythicPlus->period(641, Region::Eu));
    }

    /**
     * Checks that a period's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testPeriodDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/period/641',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['start_timestamp' => []],
            Locale::EnUs
        );

        $this->assertSame(['start_timestamp' => []], $mythicPlus->period(641));
    }

    /**
     * Checks that the season index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testSeasonIndex(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/season/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['seasons' => []]
        );

        $this->assertSame(['seasons' => []], $mythicPlus->seasonIndex(Region::Eu));
    }

    /**
     * Checks that the season index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSeasonIndexDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/season/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['seasons' => []],
            Locale::EnUs
        );

        $this->assertSame(['seasons' => []], $mythicPlus->seasonIndex());
    }

    /**
     * Checks that a season's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testSeason(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/season/13',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['periods' => []]
        );

        $this->assertSame(['periods' => []], $mythicPlus->season(13, Region::Eu));
    }

    /**
     * Checks that a season's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSeasonDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/mythic-keystone/season/13',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['periods' => []],
            Locale::EnUs
        );

        $this->assertSame(['periods' => []], $mythicPlus->season(13));
    }

    /**
     * Checks that the leaderboard index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testLeaderboardIndex(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/connected-realm/11/mythic-leaderboard/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['current_leaderboards' => []]
        );

        $this->assertSame(['current_leaderboards' => []], $mythicPlus->leaderboardIndex(11, Region::Eu));
    }

    /**
     * Checks that the leaderboard index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testLeaderboardIndexDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/connected-realm/11/mythic-leaderboard/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['current_leaderboards' => []],
            Locale::EnUs
        );

        $this->assertSame(['current_leaderboards' => []], $mythicPlus->leaderboardIndex(11));
    }

    /**
     * Checks that a leaderboard's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testLeaderboard(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/connected-realm/11/mythic-leaderboard/353/period/641',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['leading_groups' => []]
        );

        $this->assertSame(['leading_groups' => []], $mythicPlus->leaderboard(11, 353, 641, Region::Eu));
    }

    /**
     * Checks that a leaderboard's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testLeaderboardDefaultsToUs(): void
    {
        $mythicPlus = $this->serviceExpecting(
            MythicPlus::class,
            '/data/wow/connected-realm/11/mythic-leaderboard/353/period/641',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['leading_groups' => []],
            Locale::EnUs
        );

        $this->assertSame(['leading_groups' => []], $mythicPlus->leaderboard(11, 353, 641));
    }
}
