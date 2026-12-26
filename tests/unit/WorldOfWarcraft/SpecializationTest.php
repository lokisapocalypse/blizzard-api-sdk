<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Specialization::class)]
class SpecializationTest extends ServiceTestCase
{
    /**
     * Checks that a character's specializations request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/profile/wow/character/realm/character/specializations',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['specializations' => []]
        );

        $this->assertSame(['specializations' => []], $specialization->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's specializations request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $specialization = $this->serviceExpecting(
            Specialization::class,
            '/profile/wow/character/realm/character/specializations',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['specializations' => []],
            Locale::EnUs
        );

        $this->assertSame(['specializations' => []], $specialization->forCharacter('character', 'realm'));
    }
}
