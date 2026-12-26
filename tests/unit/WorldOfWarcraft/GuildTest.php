<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Adapter\Adapter;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\GameVersion;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\OAuth\TokenProvider;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Guild::class)]
class GuildTest extends ServiceTestCase
{
    /**
     * Checks that a guild's summary request goes to the profile namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['id' => 1]
        );

        $this->assertSame(['id' => 1], $guild->get('guild', 'realm', Region::Eu));
    }

    /**
     * Checks that a guild's summary request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => 1],
            Locale::EnUs
        );

        $this->assertSame(['id' => 1], $guild->get('guild', 'realm'));
    }

    /**
     * Checks that a guild's achievements request goes to the profile namespace of the given region.
     *
     * @return void
     */
    public function testAchievements(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild/achievements',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['achievements' => []]
        );

        $this->assertSame(['achievements' => []], $guild->achievements('guild', 'realm', Region::Eu));
    }

    /**
     * Checks that a guild's achievements request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAchievementsDefaultsToUs(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild/achievements',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['achievements' => []],
            Locale::EnUs
        );

        $this->assertSame(['achievements' => []], $guild->achievements('guild', 'realm'));
    }

    /**
     * Checks that a guild's activity request goes to the profile namespace of the given region.
     *
     * @return void
     */
    public function testActivity(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild/activity',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['activities' => []]
        );

        $this->assertSame(['activities' => []], $guild->activity('guild', 'realm', Region::Eu));
    }

    /**
     * Checks that a guild's activity request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testActivityDefaultsToUs(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild/activity',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['activities' => []],
            Locale::EnUs
        );

        $this->assertSame(['activities' => []], $guild->activity('guild', 'realm'));
    }

    /**
     * Checks that a guild's roster request goes to the profile namespace of the given region.
     *
     * @return void
     */
    public function testRoster(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild/roster',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['members' => []]
        );

        $this->assertSame(['members' => []], $guild->roster('guild', 'realm', Region::Eu));
    }

    /**
     * Checks that a guild's roster request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRosterDefaultsToUs(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/realm/guild/roster',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['members' => []],
            Locale::EnUs
        );

        $this->assertSame(['members' => []], $guild->roster('guild', 'realm'));
    }

    /**
     * Checks that a guild's name is turned into its slug, and that it and the realm are encoded.
     *
     * @return void
     */
    public function testAcceptsNameAndEncodesIt(): void
    {
        $guild = $this->serviceExpecting(
            Guild::class,
            '/data/wow/guild/area-52%3Fa/%C3%A9lite-of-the%2Fhorde/roster',
            ['namespace' => 'profile-us'],
            Region::Us,
            []
        );

        $this->assertSame([], $guild->roster('Élite of the/Horde', 'Area-52?a'));
    }

    /**
     * Checks that a guild of `..`, which would change the request's path, is rejected without a request.
     *
     * @return void
     */
    public function testRejectsDots(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->never())->method('get');
        $guild = new Guild($api, $this->createStub(TokenProvider::class));

        $this->expectException(NotFoundException::class);

        $guild->get('..', 'realm');
    }

    /**
     * Checks that the realm is left out of the path for WoW Forever, which has no realms.
     *
     * @return void
     */
    public function testLeavesOutRealmForForever(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->with('/data/wow/guild/guild/roster', ['namespace' => 'profile-forever-us'], 'token', Region::Us)
            ->willReturn(['members' => []]);
        $tokens = $this->createStub(TokenProvider::class);
        $tokens->method('token')->willReturn('token');
        $guild = new Guild($api, $tokens, gameVersion: GameVersion::Forever);

        $this->assertSame(['members' => []], $guild->roster('guild', 'realm'));
    }
}
