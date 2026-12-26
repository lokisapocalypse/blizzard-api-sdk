<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Statistics::class)]
class StatisticsTest extends ServiceTestCase
{
    /**
     * Checks that a character's statistics request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $statistics = $this->serviceExpecting(
            Statistics::class,
            '/profile/wow/character/realm/character/statistics',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['health' => []]
        );

        $this->assertSame(['health' => []], $statistics->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's statistics request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $statistics = $this->serviceExpecting(
            Statistics::class,
            '/profile/wow/character/realm/character/statistics',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['health' => []],
            Locale::EnUs
        );

        $this->assertSame(['health' => []], $statistics->forCharacter('character', 'realm'));
    }
}
