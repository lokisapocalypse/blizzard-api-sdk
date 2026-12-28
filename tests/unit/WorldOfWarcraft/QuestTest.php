<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Quest::class)]
class QuestTest extends ServiceTestCase
{
    /**
     * Checks that a character's quests request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/profile/wow/character/realm/character/quests',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['in_progress' => []]
        );

        $this->assertSame(['in_progress' => []], $quest->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's quests request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/profile/wow/character/realm/character/quests',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['in_progress' => []],
            Locale::EnUs
        );

        $this->assertSame(['in_progress' => []], $quest->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a character's completed quests request goes to the profile namespace of their region.
     *
     * @return void
     */
    public function testCompletedForCharacter(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/profile/wow/character/realm/character/quests/completed',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['quests' => []]
        );

        $this->assertSame(['quests' => []], $quest->completedForCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's completed quests request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCompletedForCharacterDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/profile/wow/character/realm/character/quests/completed',
            ['namespace' => 'profile-us', 'locale' => 'en_US'],
            Region::Us,
            ['quests' => []],
            Locale::EnUs
        );

        $this->assertSame(['quests' => []], $quest->completedForCharacter('character', 'realm'));
    }

    /**
     * Checks that the quest index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['categories' => []]
        );

        $this->assertSame(['categories' => []], $quest->index(Region::Eu));
    }

    /**
     * Checks that the quest index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['categories' => []], $quest->index());
    }

    /**
     * Checks that a quest's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['title' => []]
        );

        $this->assertSame(['title' => []], $quest->get(3, Region::Eu));
    }

    /**
     * Checks that a quest's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['title' => []],
            Locale::EnUs
        );

        $this->assertSame(['title' => []], $quest->get(3));
    }

    /**
     * Checks that the quest category index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testCategoryIndex(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/category/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['categories' => []]
        );

        $this->assertSame(['categories' => []], $quest->categoryIndex(Region::Eu));
    }

    /**
     * Checks that the quest category index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCategoryIndexDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/category/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['categories' => []],
            Locale::EnUs
        );

        $this->assertSame(['categories' => []], $quest->categoryIndex());
    }

    /**
     * Checks that a quest category's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testCategory(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/category/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['quests' => []]
        );

        $this->assertSame(['quests' => []], $quest->category(3, Region::Eu));
    }

    /**
     * Checks that a quest category's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testCategoryDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/category/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['quests' => []],
            Locale::EnUs
        );

        $this->assertSame(['quests' => []], $quest->category(3));
    }

    /**
     * Checks that the quest area index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testAreaIndex(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/area/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['areas' => []]
        );

        $this->assertSame(['areas' => []], $quest->areaIndex(Region::Eu));
    }

    /**
     * Checks that the quest area index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAreaIndexDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/area/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['areas' => []],
            Locale::EnUs
        );

        $this->assertSame(['areas' => []], $quest->areaIndex());
    }

    /**
     * Checks that a quest area's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testArea(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/area/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['quests' => []]
        );

        $this->assertSame(['quests' => []], $quest->area(3, Region::Eu));
    }

    /**
     * Checks that a quest area's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testAreaDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/area/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['quests' => []],
            Locale::EnUs
        );

        $this->assertSame(['quests' => []], $quest->area(3));
    }

    /**
     * Checks that the quest type index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testTypeIndex(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/type/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['types' => []]
        );

        $this->assertSame(['types' => []], $quest->typeIndex(Region::Eu));
    }

    /**
     * Checks that the quest type index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTypeIndexDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/type/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['types' => []],
            Locale::EnUs
        );

        $this->assertSame(['types' => []], $quest->typeIndex());
    }

    /**
     * Checks that a quest type's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testType(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/type/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['quests' => []]
        );

        $this->assertSame(['quests' => []], $quest->type(3, Region::Eu));
    }

    /**
     * Checks that a quest type's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testTypeDefaultsToUs(): void
    {
        $quest = $this->serviceExpecting(
            Quest::class,
            '/data/wow/quest/type/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['quests' => []],
            Locale::EnUs
        );

        $this->assertSame(['quests' => []], $quest->type(3));
    }
}
