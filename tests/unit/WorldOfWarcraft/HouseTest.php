<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(House::class)]
class HouseTest extends ServiceTestCase
{
    /**
     * Checks that a character's house request goes to the profile namespace of the given region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $house = $this->serviceExpecting(
            House::class,
            '/profile/wow/character/realm/character/house/house-2',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['id' => []]
        );

        $this->assertSame(['id' => []], $house->forCharacter('character', 'realm', 2, Region::Eu));
    }

    /**
     * Checks that a character's house request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $house = $this->serviceExpecting(
            House::class,
            '/profile/wow/character/realm/character/house/house-2',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['id' => []],
            Locale::EnUs
        );

        $this->assertSame(['id' => []], $house->forCharacter('character', 'realm', 2));
    }
}
