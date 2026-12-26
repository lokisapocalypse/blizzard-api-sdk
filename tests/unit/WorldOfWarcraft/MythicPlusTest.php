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
}
