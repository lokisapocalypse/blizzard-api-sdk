<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(HallOfFame::class)]
class HallOfFameTest extends ServiceTestCase
{
    /**
     * Checks that a raid's hall of fame request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $hallOfFame = $this->serviceExpecting(
            HallOfFame::class,
            '/data/wow/leaderboard/hall-of-fame/castle-nathria/horde',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['entries' => []]
        );

        $this->assertSame(['entries' => []], $hallOfFame->get('Castle-Nathria', 'Horde', Region::Eu));
    }

    /**
     * Checks that a raid's hall of fame request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $hallOfFame = $this->serviceExpecting(
            HallOfFame::class,
            '/data/wow/leaderboard/hall-of-fame/castle-nathria/horde',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['entries' => []],
            Locale::EnUs
        );

        $this->assertSame(['entries' => []], $hallOfFame->get('Castle-Nathria', 'Horde'));
    }
}
