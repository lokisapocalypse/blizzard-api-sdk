<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(HunterPet::class)]
class HunterPetTest extends ServiceTestCase
{
    /**
     * Checks that a character's hunter pets request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $hunterPet = $this->serviceExpecting(
            HunterPet::class,
            '/profile/wow/character/realm/character/hunter-pets',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['hunter_pets' => []]
        );

        $this->assertSame(['hunter_pets' => []], $hunterPet->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's hunter pets request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $hunterPet = $this->serviceExpecting(
            HunterPet::class,
            '/profile/wow/character/realm/character/hunter-pets',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['hunter_pets' => []],
            Locale::EnUs
        );

        $this->assertSame(['hunter_pets' => []], $hunterPet->forCharacter('character', 'realm'));
    }
}
