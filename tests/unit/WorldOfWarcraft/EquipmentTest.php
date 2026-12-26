<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Equipment::class)]
class EquipmentTest extends ServiceTestCase
{
    /**
     * Checks that a character's equipment request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $equipment = $this->serviceExpecting(
            Equipment::class,
            '/profile/wow/character/realm/character/equipment',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['equipped_items' => []]
        );

        $this->assertSame(['equipped_items' => []], $equipment->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's equipment request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $equipment = $this->serviceExpecting(
            Equipment::class,
            '/profile/wow/character/realm/character/equipment',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['equipped_items' => []],
            Locale::EnUs
        );

        $this->assertSame(['equipped_items' => []], $equipment->forCharacter('character', 'realm'));
    }
}
