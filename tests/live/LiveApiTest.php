<?php

declare(strict_types=1);

namespace Fusani\Blizzard\Live;

use Fusani\Blizzard\Adapter\GuzzleAdapter;
use Fusani\Blizzard\GameVersion;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use Fusani\Blizzard\ServiceFactory;
use Closure;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Calls every endpoint on the live api and checks the response has the shape the services expect.
 *
 * Run with `composer test:live`. It needs `BLIZZARD_CLIENT_ID` and `BLIZZARD_CLIENT_SECRET`, and is skipped
 * without them. The character endpoints also need `BLIZZARD_TEST_REALM` (a realm slug) and
 * `BLIZZARD_TEST_CHARACTER` (a lowercased character name), and `BLIZZARD_TEST_REGION` picks the region (`us` by
 * default). The account endpoint needs a user's authorization code, so it isn't covered here.
 */
#[CoversNothing]
class LiveApiTest extends TestCase
{
    /** Thunderfury, an item that has existed since launch. */
    public const ITEM_ID = 19019;

    /** Weapons, Thunderfury's item class. */
    public const ITEM_CLASS_ID = 2;

    /** One-handed swords, Thunderfury's subclass of weapon. */
    public const ITEM_SUBCLASS_ID = 7;

    /** Young Mastiff, a creature. */
    public const CREATURE_ID = 42722;

    /** Wolves, a creature family with an icon. */
    public const CREATURE_FAMILY_ID = 1;

    /** Eye of the Tiger, a spell. */
    public const SPELL_ID = 196607;

    /** Blacksmithing, a profession with skill tiers. */
    public const PROFESSION_ID = 164;

    /** Sharptalon's Claw, a quest. */
    public const QUEST_ID = 2;

    /** Razorwind Shores, a neighborhood map in the US. */
    public const NEIGHBORHOOD_MAP_ID = 2;

    /** A neighborhood on that map, the one in Blizzard's documentation. */
    public const NEIGHBORHOOD_ID = 17902;

    /** A PvP region with Classic Era seasons in the US. */
    public const PVP_REGION_ID = 1;

    /** The hunter class, the only one with hunter pets. */
    public const HUNTER_CLASS_ID = 3;

    /** How often to retry a request, so one brief error from Blizzard does not fail the suite. */
    public const MAX_RETRIES = 3;

    /** @var ServiceFactory builds the services with the live credentials */
    protected ServiceFactory $factory;

    /** @var Region the region to call */
    protected Region $region;

    /**
     * Build the factory from the live credentials, or skip the test if there are none.
     *
     * @return void
     */
    protected function setUp(): void
    {
        $clientId = $this->env('BLIZZARD_CLIENT_ID');
        $clientSecret = $this->env('BLIZZARD_CLIENT_SECRET');

        if ($clientId === null || $clientSecret === null) {
            $this->markTestSkipped('Set BLIZZARD_CLIENT_ID and BLIZZARD_CLIENT_SECRET to run the live api tests.');
        }

        $this->factory = $this->factoryFor(GameVersion::Retail);
        $this->region = Region::from($this->env('BLIZZARD_TEST_REGION') ?? 'us');
    }

    /**
     * Checks that the faction index lists factions, and the first one can be fetched by id.
     *
     * @return void
     */
    public function testFactions(): void
    {
        $service = $this->factory->createFactionService();

        $index = $service->index($this->region);
        $id = $this->firstId($index, 'factions');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that an item and its icon can be fetched.
     *
     * @return void
     */
    public function testItem(): void
    {
        $service = $this->factory->createItemService();

        $this->assertSame(self::ITEM_ID, $service->get(self::ITEM_ID, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media(self::ITEM_ID, $this->region));
    }

    /**
     * Checks that the realm index lists realms, and the first one can be fetched as a typed object.
     *
     * @return void
     */
    public function testRealms(): void
    {
        $service = $this->factory->createRealmService();

        $index = $service->index($this->region);
        $id = $this->firstId($index, 'realms');

        $this->assertIsArray($index['realms']);
        $this->assertIsArray($index['realms'][0]);
        $this->assertIsString($index['realms'][0]['slug'] ?? null);

        $realm = $service->getTyped($index['realms'][0]['slug'], $this->region);

        $this->assertSame($id, $realm->id);
        $this->assertGreaterThan(0, $realm->connectedRealmId);
    }

    /**
     * Lists the Classic versions, which have realms of their own.
     *
     * @return array<string, array{GameVersion}>
     */
    public static function classicProvider(): array
    {
        return [
            'classic' => [GameVersion::Classic],
            'classic anniversary' => [GameVersion::ClassicAnniversary],
            'classic era' => [GameVersion::ClassicEra],
        ];
    }

    /**
     * Checks that a Classic version's realm index lists realms and its game data has items.
     *
     * @param GameVersion $version the version to call
     * @return void
     */
    #[DataProvider('classicProvider')]
    public function testClassic(GameVersion $version): void
    {
        $factory = $this->factoryFor($version);

        $this->firstId($factory->createRealmService()->index($this->region), 'realms');
        $this->assertSame(
            self::ITEM_ID,
            $factory->createItemService()->get(self::ITEM_ID, $this->region)['id'] ?? null
        );
    }

    /**
     * Checks that WoW Forever's faction index lists factions.
     *
     * @return void
     */
    public function testForever(): void
    {
        $index = $this->factoryFor(GameVersion::Forever)->createFactionService()->index($this->region);

        $this->firstId($index, 'factions');
    }

    /**
     * Checks that the reputation tier index lists tiers, and the first one can be fetched by id.
     *
     * @return void
     */
    public function testReputationTiers(): void
    {
        $service = $this->factory->createReputationService();

        $index = $service->tierIndex($this->region);
        $id = $this->firstId($index, 'reputation_tiers');

        $this->assertSame($id, $service->tier($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that a character's media, mounts, Mythic+ profile, pets and reputations can be fetched.
     *
     * @return void
     */
    public function testCharacterProfile(): void
    {
        [$character, $realm] = $this->characterToTest();

        $media = $this->factory->createCharacterMediaService()->forCharacter($character, $realm, $this->region);
        $mounts = $this->factory->createMountService()->forCharacterTyped($character, $realm, $this->region);
        $mythicPlus = $this->factory->createMythicPlusService()
            ->forCharacter($character, $realm, $this->region);
        $pets = $this->factory->createPetService()->forCharacter($character, $realm, $this->region);
        $reputations = $this->factory->createReputationService()->forCharacter($character, $realm, $this->region);

        $this->assertArrayHasKey('assets', $media);
        $this->assertNotEmpty($mounts->mounts);
        $this->assertArrayHasKey('character', $mythicPlus);
        $this->assertArrayHasKey('pets', $pets);
        $this->assertArrayHasKey('reputations', $reputations);
    }

    /**
     * Checks that a character's summary, status, equipment, specializations and statistics can be fetched.
     *
     * @return void
     */
    public function testCharacterSummary(): void
    {
        [$character, $realm] = $this->characterToTest();

        $characters = $this->factory->createCharacterService();
        $summary = $characters->forCharacter($character, $realm, $this->region);
        $status = $characters->statusForCharacter($character, $realm, $this->region);
        $equipment = $this->factory->createEquipmentService()->forCharacter($character, $realm, $this->region);
        $specializations = $this->factory->createSpecializationService()
            ->forCharacter($character, $realm, $this->region);
        $statistics = $this->factory->createStatisticsService()->forCharacter($character, $realm, $this->region);

        $profile = $characters->forCharacterTyped($character, $realm, $this->region);

        $this->assertIsInt($summary['id'] ?? null);
        $this->assertSame($summary['id'], $profile->id);
        $this->assertSame($realm, $profile->realm?->slug);
        $this->assertSame($summary['id'], $status['id'] ?? null);
        $this->assertTrue($status['is_valid'] ?? null);
        $this->assertArrayHasKey('equipped_items', $equipment);
        $this->assertArrayHasKey('character', $specializations);
        $this->assertArrayHasKey('health', $statistics);
    }

    /**
     * Checks that a character's achievements, achievement statistics, dungeons and raids can be fetched.
     *
     * @return void
     */
    public function testCharacterProgress(): void
    {
        [$character, $realm] = $this->characterToTest();

        $achievements = $this->factory->createAchievementService();
        $encounters = $this->factory->createEncounterService();

        $earned = $achievements->forCharacter($character, $realm, $this->region);
        $statistics = $achievements->statisticsForCharacter($character, $realm, $this->region);
        $index = $encounters->forCharacter($character, $realm, $this->region);
        $dungeons = $encounters->dungeonsForCharacter($character, $realm, $this->region);
        $raids = $encounters->raidsForCharacter($character, $realm, $this->region);

        $this->assertArrayHasKey('total_points', $earned);
        $this->assertArrayHasKey('character', $statistics);
        $this->assertArrayHasKey('character', $index);
        $this->assertArrayHasKey('_links', $dungeons);
        $this->assertArrayHasKey('_links', $raids);
    }

    /**
     * Checks that a character's appearance, professions, PvP summary, quests and titles can be fetched.
     *
     * @return void
     */
    public function testCharacterDetails(): void
    {
        [$character, $realm] = $this->characterToTest();

        $quests = $this->factory->createQuestService();

        $appearance = $this->factory->createAppearanceService()->forCharacter($character, $realm, $this->region);
        $professions = $this->factory->createProfessionService()->forCharacter($character, $realm, $this->region);
        $pvp = $this->factory->createPvpService()->forCharacter($character, $realm, $this->region);
        $inProgress = $quests->forCharacter($character, $realm, $this->region);
        $completed = $quests->completedForCharacter($character, $realm, $this->region);
        $titles = $this->factory->createTitleService()->forCharacter($character, $realm, $this->region);

        $this->assertArrayHasKey('customizations', $appearance);
        $this->assertArrayHasKey('items', $appearance);
        $this->assertArrayHasKey('character', $professions);
        $this->assertArrayHasKey('honor_level', $pvp);
        $this->assertArrayHasKey('character', $inProgress);
        $this->assertArrayHasKey('character', $completed);
        $this->assertArrayHasKey('character', $titles);
    }

    /**
     * Checks that a character's collection index, decor, heirlooms, toys and transmogs can be fetched.
     *
     * @return void
     */
    public function testCharacterCollections(): void
    {
        [$character, $realm] = $this->characterToTest();

        $index = $this->factory->createCollectionService()->forCharacter($character, $realm, $this->region);
        $decor = $this->factory->createDecorService()->forCharacter($character, $realm, $this->region);
        $heirlooms = $this->factory->createHeirloomService()->forCharacter($character, $realm, $this->region);
        $toys = $this->factory->createToyService()->forCharacter($character, $realm, $this->region);
        $transmogs = $this->factory->createTransmogService()->forCharacter($character, $realm, $this->region);

        $this->assertArrayHasKey('pets', $index);
        $this->assertArrayHasKey('_links', $decor);
        $this->assertArrayHasKey('_links', $heirlooms);
        $this->assertArrayHasKey('_links', $toys);
        $this->assertArrayHasKey('_links', $transmogs);
    }

    /**
     * Checks that a character's best runs can be fetched for a Mythic+ season they played.
     *
     * @return void
     */
    public function testCharacterMythicPlusSeason(): void
    {
        [$character, $realm] = $this->characterToTest();

        $service = $this->factory->createMythicPlusService();
        $profile = $service->forCharacter($character, $realm, $this->region);

        if (($profile['seasons'] ?? []) === []) {
            $this->markTestSkipped('The test character has not played a Mythic+ season.');
        }

        $id = $this->firstId($profile, 'seasons');
        $season = $service->seasonForCharacter($character, $realm, $id, $this->region);

        $this->assertArrayHasKey('best_runs', $season);
    }

    /**
     * Checks that a character's rating can be fetched for a PvP bracket their summary links to.
     *
     * @return void
     */
    public function testCharacterPvpBracket(): void
    {
        [$character, $realm] = $this->characterToTest();

        $service = $this->factory->createPvpService();
        $summary = $service->forCharacter($character, $realm, $this->region);
        $links = json_encode($summary['brackets'] ?? [], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        if (preg_match('~/pvp-bracket/([^?"]+)~', $links, $matches) !== 1) {
            $this->markTestSkipped('The test character has not played a rated PvP bracket.');
        }

        $bracket = $service->bracketForCharacter($character, $realm, rawurldecode($matches[1]), $this->region);

        $this->assertArrayHasKey('rating', $bracket);
    }

    /**
     * Checks that the crest index lists borders and emblems, and that their images can be fetched.
     *
     * @return void
     */
    public function testGuildCrests(): void
    {
        $service = $this->factory->createGuildCrestService();

        $index = $service->index($this->region);
        $border = $service->borderMedia($this->firstId($index, 'borders'), $this->region);
        $emblem = $service->emblemMedia($this->firstId($index, 'emblems'), $this->region);

        $this->assertArrayHasKey('assets', $border);
        $this->assertArrayHasKey('assets', $emblem);
    }

    /**
     * Checks that the playable classes are listed, and that one can be fetched with its icon and PvP talent slots.
     *
     * @return void
     */
    public function testPlayableClasses(): void
    {
        $service = $this->factory->createPlayableClassService();

        $id = $this->firstId($service->index($this->region), 'classes');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media($id, $this->region));
        $this->assertArrayHasKey('talent_slots', $service->pvpTalentSlots($id, $this->region));
    }

    /**
     * Checks that the playable races are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testPlayableRaces(): void
    {
        $service = $this->factory->createPlayableRaceService();

        $id = $this->firstId($service->index($this->region), 'races');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that the power types are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testPowerTypes(): void
    {
        $service = $this->factory->createPowerTypeService();

        $id = $this->firstId($service->index($this->region), 'power_types');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that the specializations are listed, and that one can be fetched with its icon.
     *
     * @return void
     */
    public function testSpecializations(): void
    {
        $service = $this->factory->createSpecializationService();

        $id = $this->firstId($service->index($this->region), 'character_specializations');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media($id, $this->region));
    }

    /**
     * Checks that talents and PvP talents are listed, and that one of each can be fetched.
     *
     * @return void
     */
    public function testTalents(): void
    {
        $service = $this->factory->createTalentService();

        $id = $this->firstId($service->index($this->region), 'talents');
        $pvpId = $this->firstId($service->pvpIndex($this->region), 'pvp_talents');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertSame($pvpId, $service->pvp($pvpId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that the talent trees are listed, and that one can be fetched whole and for one specialization.
     *
     * @return void
     */
    public function testTalentTrees(): void
    {
        $service = $this->factory->createTalentService();

        $trees = $service->treeIndex($this->region)['spec_talent_trees'] ?? null;
        $this->assertIsArray($trees);

        $first = reset($trees);
        $key = is_array($first) ? $first['key'] ?? null : null;
        $href = is_array($key) ? $key['href'] ?? null : null;
        $this->assertIsString($href);
        $this->assertSame(1, preg_match('~/talent-tree/(\d+)/playable-specialization/(\d+)~', $href, $ids));

        $tree = $service->tree((int) $ids[1], $this->region);
        $specializationTree = $service->treeForSpecialization((int) $ids[1], (int) $ids[2], $this->region);

        $this->assertArrayHasKey('talent_nodes', $tree);
        $this->assertArrayHasKey('spec_talent_nodes', $specializationTree);
    }

    /**
     * Checks that the titles are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testTitles(): void
    {
        $service = $this->factory->createTitleService();

        $id = $this->firstId($service->index($this->region), 'titles');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that achievements and their categories are listed, and that one of each can be fetched.
     *
     * @return void
     */
    public function testAchievements(): void
    {
        $service = $this->factory->createAchievementService();

        $id = $this->firstId($service->index($this->region), 'achievements');
        $categoryId = $this->firstId($service->categoryIndex($this->region), 'categories');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media($id, $this->region));
        $this->assertSame($categoryId, $service->category($categoryId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that the heirlooms are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testHeirlooms(): void
    {
        $service = $this->factory->createHeirloomService();

        $id = $this->firstId($service->index($this->region), 'heirlooms');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that the mounts are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testMounts(): void
    {
        $service = $this->factory->createMountService();

        $id = $this->firstId($service->index($this->region), 'mounts');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that battle pets and their abilities are listed, and that one of each can be fetched with its icon.
     *
     * @return void
     */
    public function testPets(): void
    {
        $service = $this->factory->createPetService();

        $id = $this->firstId($service->index($this->region), 'pets');
        $abilityId = $this->firstId($service->abilityIndex($this->region), 'abilities');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media($id, $this->region));
        $this->assertSame($abilityId, $service->ability($abilityId, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->abilityMedia($abilityId, $this->region));
    }

    /**
     * Checks that the toys are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testToys(): void
    {
        $service = $this->factory->createToyService();

        $id = $this->firstId($service->index($this->region), 'toys');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that item classes are listed, and that a class and one of its subclasses can be fetched.
     *
     * @return void
     */
    public function testItemClasses(): void
    {
        $service = $this->factory->createItemService();

        $this->firstId($service->classIndex($this->region), 'item_classes');
        $this->firstId($service->class(self::ITEM_CLASS_ID, $this->region), 'item_subclasses');

        $subclass = $service->subclass(self::ITEM_CLASS_ID, self::ITEM_SUBCLASS_ID, $this->region);

        $this->assertSame(self::ITEM_SUBCLASS_ID, $subclass['id'] ?? null);
        $this->assertIsArray($subclass['item_class'] ?? null);
        $this->assertSame(self::ITEM_CLASS_ID, $subclass['item_class']['id'] ?? null);
    }

    /**
     * Checks that the item sets are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testItemSets(): void
    {
        $service = $this->factory->createItemService();

        $id = $this->firstId($service->setIndex($this->region), 'item_sets');

        $this->assertSame($id, $service->set($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that a creature can be fetched, with the image of its first display.
     *
     * @return void
     */
    public function testCreature(): void
    {
        $service = $this->factory->createCreatureService();

        $creature = $service->get(self::CREATURE_ID, $this->region);
        $displayId = $this->firstId($creature, 'creature_displays');

        $this->assertSame(self::CREATURE_ID, $creature['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->displayMedia($displayId, $this->region));
    }

    /**
     * Checks that creature families and types are listed, and that one of each can be fetched.
     *
     * @return void
     */
    public function testCreatureFamiliesAndTypes(): void
    {
        $service = $this->factory->createCreatureService();

        $this->firstId($service->familyIndex($this->region), 'creature_families');
        $typeId = $this->firstId($service->typeIndex($this->region), 'creature_types');
        $family = $service->family(self::CREATURE_FAMILY_ID, $this->region);

        $this->assertSame(self::CREATURE_FAMILY_ID, $family['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->familyMedia(self::CREATURE_FAMILY_ID, $this->region));
        $this->assertSame($typeId, $service->type($typeId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that a spell and its icon can be fetched.
     *
     * @return void
     */
    public function testSpell(): void
    {
        $service = $this->factory->createSpellService();

        $this->assertSame(self::SPELL_ID, $service->get(self::SPELL_ID, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media(self::SPELL_ID, $this->region));
    }

    /**
     * Checks that professions are listed, and that one can be fetched with its icon, a skill tier and a recipe.
     *
     * @return void
     */
    public function testProfessions(): void
    {
        $service = $this->factory->createProfessionService();

        $this->firstId($service->index($this->region), 'professions');
        $profession = $service->get(self::PROFESSION_ID, $this->region);
        $tierId = $this->firstId($profession, 'skill_tiers');
        $tier = $service->skillTier(self::PROFESSION_ID, $tierId, $this->region);

        $this->assertSame(self::PROFESSION_ID, $profession['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media(self::PROFESSION_ID, $this->region));
        $this->assertSame($tierId, $tier['id'] ?? null);
        $this->assertIsArray($tier['categories'] ?? null);

        $category = reset($tier['categories']);
        $this->assertIsArray($category);
        $recipeId = $this->firstId($category, 'recipes');

        $this->assertSame($recipeId, $service->recipe($recipeId, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->recipeMedia($recipeId, $this->region));
    }

    /**
     * Checks that quest categories, areas and types are listed, and that one of each and a quest can be fetched.
     *
     * @return void
     */
    public function testQuests(): void
    {
        $service = $this->factory->createQuestService();

        $index = $service->index($this->region);
        $categoryId = $this->firstId($service->categoryIndex($this->region), 'categories');
        $areaId = $this->firstId($service->areaIndex($this->region), 'areas');
        $typeId = $this->firstId($service->typeIndex($this->region), 'types');

        $this->assertArrayHasKey('categories', $index);
        $this->assertArrayHasKey('areas', $index);
        $this->assertArrayHasKey('types', $index);
        $this->assertSame($categoryId, $service->category($categoryId, $this->region)['id'] ?? null);
        $this->assertSame($areaId, $service->area($areaId, $this->region)['id'] ?? null);
        $this->assertSame($typeId, $service->type($typeId, $this->region)['id'] ?? null);
        $this->assertSame(self::QUEST_ID, $service->get(self::QUEST_ID, $this->region)['id'] ?? null);
    }

    /**
     * Checks that journal expansions and instances are listed, and that one of each and an image can be fetched.
     *
     * @return void
     */
    public function testJournal(): void
    {
        $service = $this->factory->createJournalService();

        $expansionId = $this->firstId($service->expansionIndex($this->region), 'tiers');
        $instanceId = $this->firstId($service->instanceIndex($this->region), 'instances');

        $this->assertSame($expansionId, $service->expansion($expansionId, $this->region)['id'] ?? null);
        $this->assertSame($instanceId, $service->instance($instanceId, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->instanceMedia($instanceId, $this->region));
    }

    /**
     * Checks that the encounter index lists encounters, and the first one can be fetched by id.
     *
     * @return void
     */
    public function testEncounters(): void
    {
        $service = $this->factory->createEncounterService();

        $id = $this->firstId($service->index($this->region), 'encounters');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that covenants, conduits and soulbinds are listed, and that one of each can be fetched.
     *
     * @return void
     */
    public function testCovenants(): void
    {
        $covenants = $this->factory->createCovenantService();
        $soulbinds = $this->factory->createSoulbindService();

        $id = $this->firstId($covenants->index($this->region), 'covenants');
        $conduitId = $this->firstId($covenants->conduitIndex($this->region), 'conduits');
        $soulbindId = $this->firstId($soulbinds->index($this->region), 'soulbinds');

        $this->assertSame($id, $covenants->get($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $covenants->media($id, $this->region));
        $this->assertSame($conduitId, $covenants->conduit($conduitId, $this->region)['id'] ?? null);
        $this->assertSame($soulbindId, $soulbinds->get($soulbindId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that azerite essences are listed and can be searched, and that the first one can be fetched with its icon.
     *
     * @return void
     */
    public function testAzeriteEssences(): void
    {
        $service = $this->factory->createAzeriteEssenceService();

        $id = $this->firstId($service->index($this->region), 'azerite_essences');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media($id, $this->region));
        $this->assertNotEmpty($service->search(['allowed_specializations.id' => 65], region: $this->region)['results'] ?? null);
    }

    /**
     * Checks that modified crafting categories and reagent slot types are listed, and that one of each can be fetched.
     *
     * @return void
     */
    public function testModifiedCrafting(): void
    {
        $service = $this->factory->createModifiedCraftingService();

        $index = $service->index($this->region);
        $categoryId = $this->firstId($service->categoryIndex($this->region), 'categories');
        $slotTypeId = $this->firstId($service->reagentSlotTypeIndex($this->region), 'slot_types');

        $this->assertArrayHasKey('categories', $index);
        $this->assertArrayHasKey('slot_types', $index);
        $this->assertSame($categoryId, $service->category($categoryId, $this->region)['id'] ?? null);
        $this->assertSame($slotTypeId, $service->reagentSlotType($slotTypeId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that a realm links to its connected realm, which lists the realm and is in the index.
     *
     * @return void
     */
    public function testConnectedRealm(): void
    {
        $service = $this->factory->createConnectedRealmService();

        $slug = $this->firstRealmSlug();
        $id = $this->connectedRealmId($slug);
        $connectedRealm = $service->get($id, $this->region);
        $index = json_encode($service->index($this->region), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        $this->assertSame($id, $connectedRealm['id'] ?? null);
        $this->assertIsArray($connectedRealm['realms'] ?? null);
        $this->assertContains($slug, array_column($connectedRealm['realms'], 'slug'));
        $this->assertStringContainsString("/connected-realm/$id?", $index);
    }

    /**
     * Checks that a connected realm's auctions can be fetched, with the memory their large response needs.
     *
     * @return void
     */
    public function testAuctions(): void
    {
        ini_set('memory_limit', '-1');

        $realmId = $this->connectedRealmId($this->firstRealmSlug());
        $auctions = $this->factory->createAuctionService()->forConnectedRealm($realmId, $this->region);

        $this->assertArrayHasKey('auctions', $auctions);
    }

    /**
     * Checks that a region's commodities can be fetched, with the time and memory their large response needs.
     *
     * @return void
     */
    public function testCommodities(): void
    {
        ini_set('memory_limit', '-1');

        $service = $this->factoryFor(GameVersion::Retail, 60)->createAuctionService();

        $this->firstId($service->commodities($this->region), 'auctions');
    }

    /**
     * Checks that a Classic connected realm's auctions can be fetched the same way as retail's.
     *
     * @return void
     */
    public function testClassicAuctions(): void
    {
        $factory = $this->factoryFor(GameVersion::Classic);

        $auctions = $factory->createAuctionService()
            ->forConnectedRealm($this->firstConnectedRealmId($factory), $this->region);

        $this->assertArrayHasKey('auctions', $auctions);
    }

    /**
     * Lists the versions whose connected realms have several auction houses.
     *
     * @return array<string, array{GameVersion}>
     */
    public static function auctionHouseProvider(): array
    {
        return [
            'classic anniversary' => [GameVersion::ClassicAnniversary],
            'classic era' => [GameVersion::ClassicEra],
        ];
    }

    /**
     * Checks that a connected realm's auction houses are listed.
     *
     * Getting one isn't checked: in December 2026 the api answered with 404 for every house it listed.
     *
     * @param GameVersion $version the version to call
     * @return void
     */
    #[DataProvider('auctionHouseProvider')]
    public function testAuctionHouses(GameVersion $version): void
    {
        $factory = $this->factoryFor($version);

        $index = $factory->createAuctionService()
            ->houseIndex($this->firstConnectedRealmId($factory), $this->region);

        $this->firstId($index, 'auctions');
    }

    /**
     * Checks that the WoW Token has a price.
     *
     * @return void
     */
    public function testWowToken(): void
    {
        $token = $this->factory->createWowTokenService()->index($this->region);

        $this->assertIsInt($token['price'] ?? null);
    }

    /**
     * Checks that the regions are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testGameRegions(): void
    {
        $service = $this->factory->createGameRegionService();

        $index = json_encode($service->index($this->region), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $this->assertSame(1, preg_match('~/region/(\d+)~', $index, $matches));

        $id = (int) $matches[1];

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that keystone affixes and Mythic+ dungeons are listed, and that one of each can be fetched.
     *
     * @return void
     */
    public function testMythicPlusAffixesAndDungeons(): void
    {
        $service = $this->factory->createMythicPlusService();

        $affixId = $this->firstId($service->affixIndex($this->region), 'affixes');
        $dungeonId = $this->firstId($service->dungeonIndex($this->region), 'dungeons');

        $this->assertArrayHasKey('dungeons', $service->index($this->region));
        $this->assertSame($affixId, $service->affix($affixId, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->affixMedia($affixId, $this->region));
        $this->assertSame($dungeonId, $service->dungeon($dungeonId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that Mythic+ seasons and periods are listed, and that the current one of each can be fetched.
     *
     * @return void
     */
    public function testMythicPlusSeasonsAndPeriods(): void
    {
        $service = $this->factory->createMythicPlusService();

        $seasonId = $this->currentId($service->seasonIndex($this->region), 'current_season');
        $periodId = $this->currentId($service->periodIndex($this->region), 'current_period');

        $this->assertSame($seasonId, $service->season($seasonId, $this->region)['id'] ?? null);
        $this->assertSame($periodId, $service->period($periodId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that a connected realm's Mythic+ leaderboards are listed, and that one can be fetched.
     *
     * @return void
     */
    public function testMythicPlusLeaderboards(): void
    {
        $service = $this->factory->createMythicPlusService();

        $realmId = $this->connectedRealmId($this->firstRealmSlug());
        $index = $service->leaderboardIndex($realmId, $this->region);

        if (($index['current_leaderboards'] ?? null) === []) {
            $this->markTestSkipped('There are no Mythic+ leaderboards between seasons.');
        }

        $dungeonId = $this->firstId($index, 'current_leaderboards');
        $periodId = $this->currentId($service->periodIndex($this->region), 'current_period');
        $leaderboard = $service->leaderboard($realmId, $dungeonId, $periodId, $this->region);

        $this->assertSame($periodId, $leaderboard['period'] ?? null);
        $this->assertArrayHasKey('map_challenge_mode_id', $leaderboard);
    }

    /**
     * Checks that PvP seasons are listed, and that the current one can be fetched with its leaderboards and rewards.
     *
     * @return void
     */
    public function testPvpSeasons(): void
    {
        $service = $this->factory->createPvpService();

        $id = $this->currentId($service->seasonIndex($this->region), 'current_season');

        $this->assertSame($id, $service->season($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('leaderboards', $service->leaderboardIndex($id, $this->region));
        $this->assertArrayHasKey('entries', $service->leaderboard($id, '3v3', $this->region));
        $this->assertArrayHasKey('rewards', $service->rewards($id, $this->region));
    }

    /**
     * Checks that the PvP tiers are listed, and that one can be fetched with its icon.
     *
     * @return void
     */
    public function testPvpTiers(): void
    {
        $service = $this->factory->createPvpService();

        $id = $this->firstId($service->tierIndex($this->region), 'tiers');

        $this->assertSame($id, $service->tier($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->tierMedia($id, $this->region));
    }

    /**
     * Checks that the housing decor is listed, and the first piece can be fetched by id.
     *
     * @return void
     */
    public function testDecor(): void
    {
        $service = $this->factory->createDecorService();

        $id = $this->firstId($service->index($this->region), 'decor_items');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that housing fixtures are listed, and the first one can be fetched by id.
     *
     * @return void
     */
    public function testFixtures(): void
    {
        $service = $this->factory->createFixtureService();

        $id = $this->firstId($service->index($this->region), 'fixtures');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that fixture hooks are listed, and the first one can be fetched by id.
     *
     * @return void
     */
    public function testFixtureHooks(): void
    {
        $service = $this->factory->createFixtureHookService();

        $id = $this->firstId($service->index($this->region), 'fixture_hooks');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that housing rooms are listed, and the first one can be fetched by id.
     *
     * @return void
     */
    public function testRooms(): void
    {
        $service = $this->factory->createRoomService();

        $id = $this->firstId($service->index($this->region), 'rooms');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
    }

    /**
     * Checks that neighborhood maps are listed, the first one can be fetched by id, and so can a neighborhood.
     *
     * @return void
     */
    public function testNeighborhoods(): void
    {
        $service = $this->factory->createNeighborhoodService();

        $id = $this->firstId($service->mapIndex($this->region), 'maps');
        $neighborhood = $service->get(self::NEIGHBORHOOD_MAP_ID, self::NEIGHBORHOOD_ID);

        $this->assertSame($id, $service->map($id, $this->region)['id'] ?? null);
        $this->assertSame(self::NEIGHBORHOOD_ID, $neighborhood['id'] ?? null);
    }

    /**
     * Checks that item appearance sets and slots are listed, and an appearance can be fetched by id.
     *
     * @return void
     */
    public function testItemAppearances(): void
    {
        $service = $this->factory->createItemAppearanceService();

        $setId = $this->firstId($service->setIndex($this->region), 'appearance_sets');
        $id = $this->firstId($service->set($setId, $this->region), 'appearances');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertNotEmpty($service->slotIndex($this->region)['slots'] ?? null);
        $this->firstId($service->slot('head', $this->region), 'appearances');
    }

    /**
     * Checks that tech talents and their trees are listed, and the first of each can be fetched by id.
     *
     * @return void
     */
    public function testTechTalents(): void
    {
        $service = $this->factory->createTechTalentService();

        $id = $this->firstId($service->index($this->region), 'talents');
        $treeId = $this->firstId($service->treeIndex($this->region), 'talent_trees');

        $this->assertSame($id, $service->get($id, $this->region)['id'] ?? null);
        $this->assertArrayHasKey('assets', $service->media($id, $this->region));
        $this->assertSame($treeId, $service->tree($treeId, $this->region)['id'] ?? null);
    }

    /**
     * Checks that a raid's hall of fame lists guilds.
     *
     * @return void
     */
    public function testHallOfFame(): void
    {
        $hallOfFame = $this->factory->createHallOfFameService()->get('castle-nathria', 'horde', $this->region);

        $this->assertNotEmpty($hallOfFame['entries'] ?? null);
    }

    /**
     * Checks that media can be searched by the kind of data they belong to.
     *
     * @return void
     */
    public function testMediaSearch(): void
    {
        $page = $this->factory->createMediaService()->search(['tags' => 'item'], 'id', 1, 5, $this->region);

        $this->assertNotEmpty($page['results'] ?? null);
    }

    /**
     * Checks that Classic Era's PvP seasons and leaderboards can be fetched by PvP region.
     *
     * @return void
     */
    public function testClassicEraPvpRegion(): void
    {
        $service = $this->factoryFor(GameVersion::ClassicEra)->createPvpService();

        // The list of PvP regions is a 404, and these IDs are only known for the US.
        $id = $this->currentId($service->regionSeasonIndex(self::PVP_REGION_ID), 'current_season');

        $this->assertSame($id, $service->regionSeason(self::PVP_REGION_ID, $id)['id'] ?? null);
        $this->assertArrayHasKey('leaderboards', $service->regionLeaderboardIndex(self::PVP_REGION_ID, $id));
        $this->assertArrayHasKey('bracket', $service->regionLeaderboard(self::PVP_REGION_ID, $id, '3v3'));
    }

    /**
     * Lists a search for each kind of data that has one, five results to a page.
     *
     * @return array<string, array{Closure(ServiceFactory, Region): array<mixed>}>
     */
    public static function searchProvider(): array
    {
        return [
            'items' => [static fn (ServiceFactory $f, Region $r): array => $f->createItemService()->search(['name.en_US' => 'Garrosh'], 'id', 1, 5, $r)],
            'creatures' => [static fn (ServiceFactory $f, Region $r): array => $f->createCreatureService()->search(['name.en_US' => 'Dragon'], 'id', 1, 5, $r)],
            'encounters' => [static fn (ServiceFactory $f, Region $r): array => $f->createEncounterService()->search(['name.en_US' => 'Ragnaros'], 'id', 1, 5, $r)],
            'spells' => [static fn (ServiceFactory $f, Region $r): array => $f->createSpellService()->search(['name.en_US' => 'Fireball'], 'id', 1, 5, $r)],
            'mounts' => [static fn (ServiceFactory $f, Region $r): array => $f->createMountService()->search(['name.en_US' => 'Turtle'], 'id', 1, 5, $r)],
            'connected realms' => [static fn (ServiceFactory $f, Region $r): array => $f->createConnectedRealmService()->search(['id' => '[1,]'], 'id', 1, 5, $r)],
            'decor' => [static fn (ServiceFactory $f, Region $r): array => $f->createDecorService()->search(['name.en_US' => 'Fireplace'], 'id', 1, 5, $r)],
            'fixtures' => [static fn (ServiceFactory $f, Region $r): array => $f->createFixtureService()->search(['name.en_US' => 'Stucco'], 'id', 1, 5, $r)],
            'fixture hooks' => [static fn (ServiceFactory $f, Region $r): array => $f->createFixtureHookService()->search(['id' => '[1,]'], 'id', 1, 5, $r)],
            'rooms' => [static fn (ServiceFactory $f, Region $r): array => $f->createRoomService()->search(['name.en_US' => 'Hallway'], 'id', 1, 5, $r)],
            'item appearances' => [static fn (ServiceFactory $f, Region $r): array => $f->createItemAppearanceService()->search(['slot.type' => 'HEAD'], 'id', 1, 5, $r)],
            'realms' => [static fn (ServiceFactory $f, Region $r): array => $f->createRealmService()->search(['id' => '[1,]'], 'id', 1, 5, $r)],
        ];
    }

    /**
     * Checks that a search finds something, and that its results have the IDs that searchAll() relies on.
     *
     * @param Closure(ServiceFactory, Region): array<mixed> $search makes the search
     * @return void
     */
    #[DataProvider('searchProvider')]
    public function testSearch(Closure $search): void
    {
        $page = $search($this->factory, $this->region);

        $this->assertArrayHasKey('pageCount', $page);
        $this->assertIsArray($page['results'] ?? null);
        $this->firstId(['results' => array_column($page['results'], 'data')], 'results');
    }

    /**
     * Checks that searchAll() gets past the 1,000 results the api stops at.
     *
     * @return void
     */
    public function testSearchAllPassesLimit(): void
    {
        $count = 0;

        foreach ($this->factory->createItemService()->searchAll([], region: $this->region) as $item) {
            if (++$count > 1000) {
                break;
            }
        }

        $this->assertSame(1001, $count);
    }

    /**
     * Checks that the test character's guild can be fetched by name, with its achievements, activity and roster.
     *
     * @return void
     */
    public function testGuild(): void
    {
        [$character, $realm] = $this->characterToTest();

        $summary = $this->factory->createCharacterService()->forCharacter($character, $realm, $this->region);
        $guild = $summary['guild'] ?? null;

        if (!is_array($guild)) {
            $this->markTestSkipped('The test character is not in a guild.');
        }

        $name = $guild['name'] ?? null;
        $guildRealm = is_array($guild['realm'] ?? null) ? $guild['realm']['slug'] ?? null : null;
        $this->assertIsString($name);
        $this->assertIsString($guildRealm);

        $service = $this->factory->createGuildService();

        $this->assertSame($name, $service->get($name, $guildRealm, $this->region)['name'] ?? null);
        $this->assertArrayHasKey('guild', $service->achievements($name, $guildRealm, $this->region));
        $this->assertArrayHasKey('guild', $service->activity($name, $guildRealm, $this->region));
        $this->assertArrayHasKey('members', $service->roster($name, $guildRealm, $this->region));
    }

    /**
     * Checks that a hunter's pets can be fetched.
     *
     * @return void
     */
    public function testHunterPets(): void
    {
        [$character, $realm] = $this->characterToTest();

        $summary = $this->factory->createCharacterService()->forCharacter($character, $realm, $this->region);
        $class = $summary['character_class'] ?? null;

        if (!is_array($class) || ($class['id'] ?? null) !== self::HUNTER_CLASS_ID) {
            $this->markTestSkipped('The test character is not a hunter.');
        }

        $pets = $this->factory->createHunterPetService()->forCharacter($character, $realm, $this->region);

        $this->assertArrayHasKey('character', $pets);
    }

    /**
     * Checks that a character's soulbinds can be fetched, if they joined a covenant.
     *
     * @return void
     */
    public function testSoulbinds(): void
    {
        [$character, $realm] = $this->characterToTest();

        $summary = $this->factory->createCharacterService()->forCharacter($character, $realm, $this->region);

        if (!isset($summary['covenant_progress'])) {
            $this->markTestSkipped('The test character has not joined a covenant.');
        }

        $soulbinds = $this->factory->createSoulbindService()->forCharacter($character, $realm, $this->region);

        $this->assertArrayHasKey('character', $soulbinds);
    }

    /**
     * Get the character to call the character endpoints with, or skip the test if none is set.
     *
     * @return array{string, string} the character's name and the realm's slug
     */
    protected function characterToTest(): array
    {
        $realm = $this->env('BLIZZARD_TEST_REALM');
        $character = $this->env('BLIZZARD_TEST_CHARACTER');

        if ($realm === null || $character === null) {
            $this->markTestSkipped('Set BLIZZARD_TEST_REALM and BLIZZARD_TEST_CHARACTER to check the character endpoints.');
        }

        return [$character, $realm];
    }

    /**
     * Build a factory for a version of the game from the live credentials.
     *
     * @param GameVersion $version the version to call
     * @param float $timeout seconds a request may take
     * @return ServiceFactory
     */
    protected function factoryFor(
        GameVersion $version,
        float $timeout = GuzzleAdapter::DEFAULT_TIMEOUT
    ): ServiceFactory {
        return new ServiceFactory(
            $this->env('BLIZZARD_CLIENT_ID') ?? '',
            $this->env('BLIZZARD_CLIENT_SECRET') ?? '',
            locale: Locale::EnUs,
            timeout: $timeout,
            maxRetries: self::MAX_RETRIES,
            gameVersion: $version
        );
    }

    /**
     * Get a non-empty environment variable.
     *
     * @param string $name the variable's name
     * @return string|null the value, or null if it's unset or empty
     */
    protected function env(string $name): ?string
    {
        $value = getenv($name);

        return is_string($value) && $value !== '' ? $value : null;
    }

    /**
     * Check that an index response lists entries with ids, and get the first one's id.
     *
     * @param array<mixed> $index the index response
     * @param string $key the key the entries are under, e.g. `factions`
     * @return int the first entry's id
     */
    protected function firstId(array $index, string $key): int
    {
        $entries = $index[$key] ?? null;

        $this->assertIsArray($entries, "The index has no \"$key\" list.");
        $this->assertNotEmpty($entries, "The \"$key\" list is empty.");

        $first = reset($entries);

        $this->assertIsArray($first);
        $this->assertIsInt($first['id'] ?? null, "The first entry in \"$key\" has no id.");

        return $first['id'];
    }

    /**
     * Get the slug of the first realm in the index.
     *
     * @return string
     */
    protected function firstRealmSlug(): string
    {
        $realms = $this->factory->createRealmService()->index($this->region)['realms'] ?? null;
        $this->assertIsArray($realms);

        $first = reset($realms);
        $slug = is_array($first) ? $first['slug'] ?? null : null;
        $this->assertIsString($slug);

        return $slug;
    }

    /**
     * Get the ID of the first connected realm in a version's index, which has only links.
     *
     * @param ServiceFactory $factory a factory for the version
     * @return int
     */
    protected function firstConnectedRealmId(ServiceFactory $factory): int
    {
        $index = json_encode(
            $factory->createConnectedRealmService()->index($this->region),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES
        );
        $this->assertSame(1, preg_match('~/connected-realm/(\d+)~', $index, $matches));

        return (int) $matches[1];
    }

    /**
     * Get the ID of a realm's connected realm, from the link in the realm's response.
     *
     * @param string $slug the realm's slug
     * @return int
     */
    protected function connectedRealmId(string $slug): int
    {
        $link = $this->factory->createRealmService()->get($slug, $this->region)['connected_realm'] ?? null;
        $href = is_array($link) ? $link['href'] ?? null : null;
        $this->assertIsString($href);
        $this->assertSame(1, preg_match('~/connected-realm/(\d+)~', $href, $matches));

        return (int) $matches[1];
    }

    /**
     * Check that an index response says which entry is the current one, and get its id.
     *
     * @param array<mixed> $index the index response
     * @param string $key the key the current entry is under, e.g. `current_season`
     * @return int
     */
    protected function currentId(array $index, string $key): int
    {
        $current = $index[$key] ?? null;

        $this->assertIsArray($current, "The index has no \"$key\".");
        $this->assertIsInt($current['id'] ?? null, "The \"$key\" has no id.");

        return $current['id'];
    }
}
