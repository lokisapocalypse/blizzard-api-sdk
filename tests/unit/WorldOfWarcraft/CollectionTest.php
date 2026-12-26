<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Collection::class)]
class CollectionTest extends ServiceTestCase
{
    /**
     * Checks that a character's collection index request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $collection = $this->serviceExpecting(
            Collection::class,
            '/profile/wow/character/realm/character/collections',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['pets' => []]
        );

        $this->assertSame(['pets' => []], $collection->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's collection index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $collection = $this->serviceExpecting(
            Collection::class,
            '/profile/wow/character/realm/character/collections',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['pets' => []],
            Locale::EnUs
        );

        $this->assertSame(['pets' => []], $collection->forCharacter('character', 'realm'));
    }
}
