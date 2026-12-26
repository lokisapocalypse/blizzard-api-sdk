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
}
