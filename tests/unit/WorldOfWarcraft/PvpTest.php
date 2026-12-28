<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Adapter\Adapter;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\OAuth\TokenProvider;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Pvp::class)]
class PvpTest extends ServiceTestCase
{
    /**
     * Checks that a character's PvP summary request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/profile/wow/character/realm/character/pvp-summary',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['brackets' => []]
        );

        $this->assertSame(['brackets' => []], $pvp->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's PvP summary request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/profile/wow/character/realm/character/pvp-summary',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['brackets' => []],
            Locale::EnUs
        );

        $this->assertSame(['brackets' => []], $pvp->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's PvP bracket request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testBracketForCharacter(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/profile/wow/character/realm/character/pvp-bracket/3v3',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['season' => []]
        );

        $this->assertSame(['season' => []], $pvp->bracketForCharacter('character', 'realm', '3v3', Region::Eu));
    }

    /**
     * Checks that a character's PvP bracket request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testBracketForCharacterDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/profile/wow/character/realm/character/pvp-bracket/3v3',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['season' => []],
            Locale::EnUs
        );

        $this->assertSame(['season' => []], $pvp->bracketForCharacter('character', 'realm', '3v3'));
    }

    /**
     * Checks that a bracket is lowercased and encoded, so it can't change which endpoint is requested.
     *
     * @return void
     */
    public function testBracketForCharacterEncodesBracket(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/profile/wow/character/realm/character/pvp-bracket/rbg%2F..%3Fa',
            ['namespace' => 'profile-us'],
            Region::Us,
            []
        );

        $this->assertSame([], $pvp->bracketForCharacter('character', 'realm', 'RBG/..?a'));
    }

    /**
     * Checks that a bracket of `..`, which would change the request's path, is rejected without a request.
     *
     * @return void
     */
    public function testBracketForCharacterRejectsDots(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->never())->method('get');
        $pvp = new Pvp($api, $this->createStub(TokenProvider::class));

        $this->expectException(NotFoundException::class);

        $pvp->bracketForCharacter('character', 'realm', '..');
    }

    /**
     * Checks that the season index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testSeasonIndex(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['seasons' => []]
        );

        $this->assertSame(['seasons' => []], $pvp->seasonIndex(Region::Eu));
    }

    /**
     * Checks that the season index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSeasonIndexDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['seasons' => []],
            Locale::EnUs
        );

        $this->assertSame(['seasons' => []], $pvp->seasonIndex());
    }

    /**
     * Checks that a season's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testSeason(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['leaderboards' => []]
        );

        $this->assertSame(['leaderboards' => []], $pvp->season(40, Region::Eu));
    }

    /**
     * Checks that a season's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testSeasonDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['leaderboards' => []],
            Locale::EnUs
        );

        $this->assertSame(['leaderboards' => []], $pvp->season(40));
    }

    /**
     * Checks that the leaderboard index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testLeaderboardIndex(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40/pvp-leaderboard/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['leaderboards' => []]
        );

        $this->assertSame(['leaderboards' => []], $pvp->leaderboardIndex(40, Region::Eu));
    }

    /**
     * Checks that the leaderboard index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testLeaderboardIndexDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40/pvp-leaderboard/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['leaderboards' => []],
            Locale::EnUs
        );

        $this->assertSame(['leaderboards' => []], $pvp->leaderboardIndex(40));
    }

    /**
     * Checks that a leaderboard's request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testLeaderboard(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40/pvp-leaderboard/3v3',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['entries' => []]
        );

        $this->assertSame(['entries' => []], $pvp->leaderboard(40, '3v3', Region::Eu));
    }

    /**
     * Checks that a leaderboard's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testLeaderboardDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40/pvp-leaderboard/3v3',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['entries' => []],
            Locale::EnUs
        );

        $this->assertSame(['entries' => []], $pvp->leaderboard(40, '3v3'));
    }

    /**
     * Checks that a season's rewards request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testRewards(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40/pvp-reward/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['rewards' => []]
        );

        $this->assertSame(['rewards' => []], $pvp->rewards(40, Region::Eu));
    }

    /**
     * Checks that a season's rewards request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRewardsDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40/pvp-reward/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['rewards' => []],
            Locale::EnUs
        );

        $this->assertSame(['rewards' => []], $pvp->rewards(40));
    }

    /**
     * Checks that the tier index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTierIndex(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-tier/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['tiers' => []]
        );

        $this->assertSame(['tiers' => []], $pvp->tierIndex(Region::Eu));
    }

    /**
     * Checks that the tier index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTierIndexDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-tier/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['tiers' => []],
            Locale::EnUs
        );

        $this->assertSame(['tiers' => []], $pvp->tierIndex());
    }

    /**
     * Checks that a tier's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTier(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-tier/5',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['min_rating' => []]
        );

        $this->assertSame(['min_rating' => []], $pvp->tier(5, Region::Eu));
    }

    /**
     * Checks that a tier's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTierDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-tier/5',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['min_rating' => []],
            Locale::EnUs
        );

        $this->assertSame(['min_rating' => []], $pvp->tier(5));
    }

    /**
     * Checks that a tier's media request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTierMedia(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/media/pvp-tier/5',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $pvp->tierMedia(5, Region::Eu));
    }

    /**
     * Checks that a tier's media request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTierMediaDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/media/pvp-tier/5',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $pvp->tierMedia(5));
    }

    /**
     * Checks that a bracket is lowercased and encoded, so it can't change which endpoint is requested.
     *
     * @return void
     */
    public function testLeaderboardEncodesBracket(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-season/40/pvp-leaderboard/a%2F..%3Fb',
            ['namespace' => 'dynamic-us'],
            Region::Us,
            []
        );

        $this->assertSame([], $pvp->leaderboard(40, 'A/..?b'));
    }

    /**
     * Checks that a bracket of `..`, which would change the request's path, is rejected without a request.
     *
     * @return void
     */
    public function testLeaderboardRejectsDots(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->never())->method('get');
        $pvp = new Pvp($api, $this->createStub(TokenProvider::class));

        $this->expectException(NotFoundException::class);

        $pvp->leaderboard(40, '..');
    }

    /**
     * Checks that the PvP region index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testRegionIndex(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['pvp_regions' => []]
        );

        $this->assertSame(['pvp_regions' => []], $pvp->regionIndex(Region::Eu));
    }

    /**
     * Checks that the PvP region index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRegionIndexDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['pvp_regions' => []],
            Locale::EnUs
        );

        $this->assertSame(['pvp_regions' => []], $pvp->regionIndex());
    }

    /**
     * Checks that a PvP region's season index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testRegionSeasonIndex(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['seasons' => []]
        );

        $this->assertSame(['seasons' => []], $pvp->regionSeasonIndex(1, Region::Eu));
    }

    /**
     * Checks that a PvP region's season index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRegionSeasonIndexDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['seasons' => []],
            Locale::EnUs
        );

        $this->assertSame(['seasons' => []], $pvp->regionSeasonIndex(1));
    }

    /**
     * Checks that a PvP region's season request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testRegionSeason(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $pvp->regionSeason(1, 4, Region::Eu));
    }

    /**
     * Checks that a PvP region's season request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRegionSeasonDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $pvp->regionSeason(1, 4));
    }

    /**
     * Checks that a PvP region's leaderboard index request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testRegionLeaderboardIndex(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4/pvp-leaderboard/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['leaderboards' => []]
        );

        $this->assertSame(['leaderboards' => []], $pvp->regionLeaderboardIndex(1, 4, Region::Eu));
    }

    /**
     * Checks that a PvP region's leaderboard index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRegionLeaderboardIndexDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4/pvp-leaderboard/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['leaderboards' => []],
            Locale::EnUs
        );

        $this->assertSame(['leaderboards' => []], $pvp->regionLeaderboardIndex(1, 4));
    }

    /**
     * Checks that a PvP region's leaderboard request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testRegionLeaderboard(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4/pvp-leaderboard/3v3',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['entries' => []]
        );

        $this->assertSame(['entries' => []], $pvp->regionLeaderboard(1, 4, '3V3', Region::Eu));
    }

    /**
     * Checks that a PvP region's leaderboard request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRegionLeaderboardDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4/pvp-leaderboard/3v3',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['entries' => []],
            Locale::EnUs
        );

        $this->assertSame(['entries' => []], $pvp->regionLeaderboard(1, 4, '3V3'));
    }

    /**
     * Checks that a PvP region's rewards request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testRegionRewards(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4/pvp-reward/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['rewards' => []]
        );

        $this->assertSame(['rewards' => []], $pvp->regionRewards(1, 4, Region::Eu));
    }

    /**
     * Checks that a PvP region's rewards request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRegionRewardsDefaultsToUs(): void
    {
        $pvp = $this->serviceExpecting(
            Pvp::class,
            '/data/wow/pvp-region/1/pvp-season/4/pvp-reward/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['rewards' => []],
            Locale::EnUs
        );

        $this->assertSame(['rewards' => []], $pvp->regionRewards(1, 4));
    }
}
