<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Encounter::class)]
class EncounterTest extends ServiceTestCase
{
    /**
     * Checks that a character's encounter index request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['raids' => []]
        );

        $this->assertSame(['raids' => []], $encounter->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's encounter index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['raids' => []],
            Locale::EnUs
        );

        $this->assertSame(['raids' => []], $encounter->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's dungeon encounters request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testDungeonsForCharacter(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/dungeons',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['expansions' => []]
        );

        $this->assertSame(['expansions' => []], $encounter->dungeonsForCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's dungeon encounters request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testDungeonsForCharacterDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/dungeons',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['expansions' => []],
            Locale::EnUs
        );

        $this->assertSame(['expansions' => []], $encounter->dungeonsForCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's raid encounters request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testRaidsForCharacter(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/raids',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['expansions' => []]
        );

        $this->assertSame(['expansions' => []], $encounter->raidsForCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's raid encounters request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testRaidsForCharacterDefaultsToUs(): void
    {
        $encounter = $this->serviceExpecting(
            Encounter::class,
            '/profile/wow/character/realm/character/encounters/raids',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['expansions' => []],
            Locale::EnUs
        );

        $this->assertSame(['expansions' => []], $encounter->raidsForCharacter('character', 'realm'));
    }
}
