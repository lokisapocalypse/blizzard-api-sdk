<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Profession::class)]
class ProfessionTest extends ServiceTestCase
{
    /**
     * Checks that a character's professions request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/profile/wow/character/realm/character/professions',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['primaries' => []]
        );

        $this->assertSame(['primaries' => []], $profession->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's professions request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $profession = $this->serviceExpecting(
            Profession::class,
            '/profile/wow/character/realm/character/professions',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['primaries' => []],
            Locale::EnUs
        );

        $this->assertSame(['primaries' => []], $profession->forCharacter('character', 'realm'));
    }
}
