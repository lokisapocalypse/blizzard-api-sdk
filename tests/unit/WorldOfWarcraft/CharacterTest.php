<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Character::class)]
class CharacterTest extends ServiceTestCase
{
    /**
     * Checks that a character's profile summary request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $character = $this->serviceExpecting(
            Character::class,
            '/profile/wow/character/realm/character',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $character->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's profile summary request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $character = $this->serviceExpecting(
            Character::class,
            '/profile/wow/character/realm/character',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $character->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's status request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testStatusForCharacter(): void
    {
        $character = $this->serviceExpecting(
            Character::class,
            '/profile/wow/character/realm/character/status',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['is_valid' => []]
        );

        $this->assertSame(['is_valid' => []], $character->statusForCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's status request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testStatusForCharacterDefaultsToUs(): void
    {
        $character = $this->serviceExpecting(
            Character::class,
            '/profile/wow/character/realm/character/status',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['is_valid' => []],
            Locale::EnUs
        );

        $this->assertSame(['is_valid' => []], $character->statusForCharacter('character', 'realm'));
    }
}
