<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Decor::class)]
class DecorTest extends ServiceTestCase
{
    /**
     * Checks that a character's decor collection request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/profile/wow/character/realm/character/collections/decor',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['decor_collected' => []]
        );

        $this->assertSame(['decor_collected' => []], $decor->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's decor collection request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $decor = $this->serviceExpecting(
            Decor::class,
            '/profile/wow/character/realm/character/collections/decor',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['decor_collected' => []],
            Locale::EnUs
        );

        $this->assertSame(['decor_collected' => []], $decor->forCharacter('character', 'realm'));
    }
}
