<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Transmog::class)]
class TransmogTest extends ServiceTestCase
{
    /**
     * Checks that a character's transmog collection request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $transmog = $this->serviceExpecting(
            Transmog::class,
            '/profile/wow/character/realm/character/collections/transmogs',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['slots' => []]
        );

        $this->assertSame(['slots' => []], $transmog->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's transmog collection request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $transmog = $this->serviceExpecting(
            Transmog::class,
            '/profile/wow/character/realm/character/collections/transmogs',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['slots' => []],
            Locale::EnUs
        );

        $this->assertSame(['slots' => []], $transmog->forCharacter('character', 'realm'));
    }
}
