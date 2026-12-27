<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(WowToken::class)]
class WowTokenTest extends ServiceTestCase
{
    /**
     * Checks that the token price request goes to the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $wowToken = $this->serviceExpecting(
            WowToken::class,
            '/data/wow/token/index',
            ['namespace' => 'dynamic-eu'],
            Region::Eu,
            ['price' => []]
        );

        $this->assertSame(['price' => []], $wowToken->index(Region::Eu));
    }

    /**
     * Checks that the token price request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $wowToken = $this->serviceExpecting(
            WowToken::class,
            '/data/wow/token/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['price' => []],
            Locale::EnUs
        );

        $this->assertSame(['price' => []], $wowToken->index());
    }
}
