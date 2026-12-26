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
}
