<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Toy::class)]
class ToyTest extends ServiceTestCase
{
    /**
     * Checks that a character's toy collection request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $toy = $this->serviceExpecting(
            Toy::class,
            '/profile/wow/character/realm/character/collections/toys',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['toys' => []]
        );

        $this->assertSame(['toys' => []], $toy->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's toy collection request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $toy = $this->serviceExpecting(
            Toy::class,
            '/profile/wow/character/realm/character/collections/toys',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['toys' => []],
            Locale::EnUs
        );

        $this->assertSame(['toys' => []], $toy->forCharacter('character', 'realm'));
    }
}
