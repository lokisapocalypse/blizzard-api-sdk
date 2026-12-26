<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(CharacterMedia::class)]
class CharacterMediaTest extends ServiceTestCase
{
    /**
     * Checks that a character's media is fetched from the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $media = $this->serviceExpecting(
            CharacterMedia::class,
            '/profile/wow/character/realm/character/character-media',
            ['namespace' => 'profile-tw'],
            Region::Tw,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $media->forCharacter('character', 'realm', Region::Tw));
    }

    /**
     * Checks that the locale is sent with the request when one is set.
     *
     * @return void
     */
    public function testForCharacterSendsLocale(): void
    {
        $media = $this->serviceExpecting(
            CharacterMedia::class,
            '/profile/wow/character/realm/character/character-media',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $media->forCharacter('character', 'realm', Region::Us));
    }

    /**
     * Checks that a character's media comes from the US when no region is given.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $media = $this->serviceExpecting(
            CharacterMedia::class,
            '/profile/wow/character/realm/character/character-media',
            ['namespace' => 'profile-us'],
            Region::Us,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $media->forCharacter('character', 'realm'));
    }
}
