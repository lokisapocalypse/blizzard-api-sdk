<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(PowerType::class)]
class PowerTypeTest extends ServiceTestCase
{
    /**
     * Checks that the power type index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $powerType = $this->serviceExpecting(
            PowerType::class,
            '/data/wow/power-type/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['power_types' => []]
        );

        $this->assertSame(['power_types' => []], $powerType->index(Region::Eu));
    }

    /**
     * Checks that the power type index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $powerType = $this->serviceExpecting(
            PowerType::class,
            '/data/wow/power-type/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['power_types' => []],
            Locale::EnUs
        );

        $this->assertSame(['power_types' => []], $powerType->index());
    }

    /**
     * Checks that a power type's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $powerType = $this->serviceExpecting(
            PowerType::class,
            '/data/wow/power-type/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $powerType->get(3, Region::Eu));
    }

    /**
     * Checks that a power type's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $powerType = $this->serviceExpecting(
            PowerType::class,
            '/data/wow/power-type/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $powerType->get(3));
    }
}
