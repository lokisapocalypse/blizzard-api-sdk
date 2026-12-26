<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(GuildCrest::class)]
class GuildCrestTest extends ServiceTestCase
{
    /**
     * Checks that the crest parts request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $guildCrest = $this->serviceExpecting(
            GuildCrest::class,
            '/data/wow/guild-crest/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['borders' => []]
        );

        $this->assertSame(['borders' => []], $guildCrest->index(Region::Eu));
    }

    /**
     * Checks that the crest parts request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $guildCrest = $this->serviceExpecting(
            GuildCrest::class,
            '/data/wow/guild-crest/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['borders' => []],
            Locale::EnUs
        );

        $this->assertSame(['borders' => []], $guildCrest->index());
    }

    /**
     * Checks that a crest border's image request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testBorderMedia(): void
    {
        $guildCrest = $this->serviceExpecting(
            GuildCrest::class,
            '/data/wow/media/guild-crest/border/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $guildCrest->borderMedia(3, Region::Eu));
    }

    /**
     * Checks that a crest border's image request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testBorderMediaDefaultsToUs(): void
    {
        $guildCrest = $this->serviceExpecting(
            GuildCrest::class,
            '/data/wow/media/guild-crest/border/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $guildCrest->borderMedia(3));
    }

    /**
     * Checks that a crest emblem's image request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testEmblemMedia(): void
    {
        $guildCrest = $this->serviceExpecting(
            GuildCrest::class,
            '/data/wow/media/guild-crest/emblem/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $guildCrest->emblemMedia(3, Region::Eu));
    }

    /**
     * Checks that a crest emblem's image request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testEmblemMediaDefaultsToUs(): void
    {
        $guildCrest = $this->serviceExpecting(
            GuildCrest::class,
            '/data/wow/media/guild-crest/emblem/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $guildCrest->emblemMedia(3));
    }
}
