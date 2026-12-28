<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Journal::class)]
class JournalTest extends ServiceTestCase
{
    /**
     * Checks that the journal expansion index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testExpansionIndex(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-expansion/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['tiers' => []]
        );

        $this->assertSame(['tiers' => []], $journal->expansionIndex(Region::Eu));
    }

    /**
     * Checks that the journal expansion index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testExpansionIndexDefaultsToUs(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-expansion/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['tiers' => []],
            Locale::EnUs
        );

        $this->assertSame(['tiers' => []], $journal->expansionIndex());
    }

    /**
     * Checks that a journal expansion's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testExpansion(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-expansion/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['dungeons' => []]
        );

        $this->assertSame(['dungeons' => []], $journal->expansion(3, Region::Eu));
    }

    /**
     * Checks that a journal expansion's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testExpansionDefaultsToUs(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-expansion/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['dungeons' => []],
            Locale::EnUs
        );

        $this->assertSame(['dungeons' => []], $journal->expansion(3));
    }

    /**
     * Checks that the journal instance index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testInstanceIndex(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-instance/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['instances' => []]
        );

        $this->assertSame(['instances' => []], $journal->instanceIndex(Region::Eu));
    }

    /**
     * Checks that the journal instance index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testInstanceIndexDefaultsToUs(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-instance/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['instances' => []],
            Locale::EnUs
        );

        $this->assertSame(['instances' => []], $journal->instanceIndex());
    }

    /**
     * Checks that a journal instance's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testInstance(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-instance/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['encounters' => []]
        );

        $this->assertSame(['encounters' => []], $journal->instance(3, Region::Eu));
    }

    /**
     * Checks that a journal instance's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testInstanceDefaultsToUs(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/journal-instance/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['encounters' => []],
            Locale::EnUs
        );

        $this->assertSame(['encounters' => []], $journal->instance(3));
    }

    /**
     * Checks that a journal instance's image request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testInstanceMedia(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/media/journal-instance/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $journal->instanceMedia(3, Region::Eu));
    }

    /**
     * Checks that a journal instance's image request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testInstanceMediaDefaultsToUs(): void
    {
        $journal = $this->serviceExpecting(
            Journal::class,
            '/data/wow/media/journal-instance/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $journal->instanceMedia(3));
    }
}
