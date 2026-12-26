<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Appearance::class)]
class AppearanceTest extends ServiceTestCase
{
    /**
     * Checks that a character's appearance request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $appearance = $this->serviceExpecting(
            Appearance::class,
            '/profile/wow/character/realm/character/appearance',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['items' => []]
        );

        $this->assertSame(['items' => []], $appearance->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's appearance request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $appearance = $this->serviceExpecting(
            Appearance::class,
            '/profile/wow/character/realm/character/appearance',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['items' => []],
            Locale::EnUs
        );

        $this->assertSame(['items' => []], $appearance->forCharacter('character', 'realm'));
    }
}
