<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(AzeriteEssence::class)]
class AzeriteEssenceTest extends ServiceTestCase
{
    /**
     * Checks that the azerite essence index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/azerite-essence/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['azerite_essences' => []]
        );

        $this->assertSame(['azerite_essences' => []], $azeriteEssence->index(Region::Eu));
    }

    /**
     * Checks that the azerite essence index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/azerite-essence/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['azerite_essences' => []],
            Locale::EnUs
        );

        $this->assertSame(['azerite_essences' => []], $azeriteEssence->index());
    }

    /**
     * Checks that an azerite essence's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/azerite-essence/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $azeriteEssence->get(3, Region::Eu));
    }

    /**
     * Checks that an azerite essence's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/azerite-essence/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $azeriteEssence->get(3));
    }

    /**
     * Checks that an azerite essence's icon request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testMedia(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/media/azerite-essence/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['assets' => []]
        );

        $this->assertSame(['assets' => []], $azeriteEssence->media(3, Region::Eu));
    }

    /**
     * Checks that an azerite essence's icon request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testMediaDefaultsToUs(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/media/azerite-essence/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['assets' => []],
            Locale::EnUs
        );

        $this->assertSame(['assets' => []], $azeriteEssence->media(3));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/search/azerite-essence',
            [
                'allowed_specializations.id' => '65',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $azeriteEssence->search(['allowed_specializations.id' => 65], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $azeriteEssence = $this->serviceExpecting(
            AzeriteEssence::class,
            '/data/wow/search/azerite-essence',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $azeriteEssence->search());
    }
}
