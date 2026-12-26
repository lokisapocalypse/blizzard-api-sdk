<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Realm::class)]
class RealmTest extends ServiceTestCase
{
    /**
     * Checks that the realm index is fetched from the dynamic namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/realm/index',
            ['namespace' => 'dynamic-cn'],
            Region::Cn,
            ['realms' => []]
        );

        $this->assertSame(['realms' => []], $realm->index(Region::Cn));
    }

    /**
     * Checks that the locale is sent with the request when one is set.
     *
     * @return void
     */
    public function testIndexSendsLocale(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/realm/index',
            ['namespace' => 'dynamic-us', 'locale' => 'en_US'],
            Region::Us,
            ['realms' => []],
            Locale::EnUs
        );

        $this->assertSame(['realms' => []], $realm->index(Region::Us));
    }

    /**
     * Checks that the realm index comes from the US when no region is given.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $realm = $this->serviceExpecting(
            Realm::class,
            '/data/wow/realm/index',
            ['namespace' => 'dynamic-us'],
            Region::Us,
            ['realms' => []]
        );

        $this->assertSame(['realms' => []], $realm->index());
    }
}
