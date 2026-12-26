<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Title::class)]
class TitleTest extends ServiceTestCase
{
    /**
     * Checks that a character's titles request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/profile/wow/character/realm/character/titles',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['titles' => []]
        );

        $this->assertSame(['titles' => []], $title->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's titles request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $title = $this->serviceExpecting(
            Title::class,
            '/profile/wow/character/realm/character/titles',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['titles' => []],
            Locale::EnUs
        );

        $this->assertSame(['titles' => []], $title->forCharacter('character', 'realm'));
    }
}
