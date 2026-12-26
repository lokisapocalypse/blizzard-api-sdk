<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Soulbind::class)]
class SoulbindTest extends ServiceTestCase
{
    /**
     * Checks that a character's soulbinds request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/profile/wow/character/realm/character/soulbinds',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['soulbinds' => []]
        );

        $this->assertSame(['soulbinds' => []], $soulbind->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's soulbinds request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $soulbind = $this->serviceExpecting(
            Soulbind::class,
            '/profile/wow/character/realm/character/soulbinds',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['soulbinds' => []],
            Locale::EnUs
        );

        $this->assertSame(['soulbinds' => []], $soulbind->forCharacter('character', 'realm'));
    }
}
