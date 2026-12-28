<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use Closure;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use ReflectionParameter;
use ReflectionProperty;
use SensitiveParameter;

#[CoversClass(ServiceFactory::class)]
class ServiceFactoryTest extends TestCase
{
    /**
     * Lists each factory method with the service class it should build.
     *
     * @return array<string, array{string, class-string}>
     */
    public static function serviceProvider(): array
    {
        return [
            'account' => ['createAccountService', WorldOfWarcraft\Account::class],
            'achievement' => ['createAchievementService', WorldOfWarcraft\Achievement::class],
            'appearance' => ['createAppearanceService', WorldOfWarcraft\Appearance::class],
            'auction' => ['createAuctionService', WorldOfWarcraft\Auction::class],
            'azerite essence' => ['createAzeriteEssenceService', WorldOfWarcraft\AzeriteEssence::class],
            'character' => ['createCharacterService', WorldOfWarcraft\Character::class],
            'character media' => ['createCharacterMediaService', WorldOfWarcraft\CharacterMedia::class],
            'collection' => ['createCollectionService', WorldOfWarcraft\Collection::class],
            'connected realm' => ['createConnectedRealmService', WorldOfWarcraft\ConnectedRealm::class],
            'covenant' => ['createCovenantService', WorldOfWarcraft\Covenant::class],
            'creature' => ['createCreatureService', WorldOfWarcraft\Creature::class],
            'decor' => ['createDecorService', WorldOfWarcraft\Decor::class],
            'encounter' => ['createEncounterService', WorldOfWarcraft\Encounter::class],
            'equipment' => ['createEquipmentService', WorldOfWarcraft\Equipment::class],
            'faction' => ['createFactionService', WorldOfWarcraft\Faction::class],
            'fixture' => ['createFixtureService', WorldOfWarcraft\Fixture::class],
            'fixture hook' => ['createFixtureHookService', WorldOfWarcraft\FixtureHook::class],
            'game region' => ['createGameRegionService', WorldOfWarcraft\GameRegion::class],
            'guild' => ['createGuildService', WorldOfWarcraft\Guild::class],
            'guild crest' => ['createGuildCrestService', WorldOfWarcraft\GuildCrest::class],
            'hall of fame' => ['createHallOfFameService', WorldOfWarcraft\HallOfFame::class],
            'heirloom' => ['createHeirloomService', WorldOfWarcraft\Heirloom::class],
            'house' => ['createHouseService', WorldOfWarcraft\House::class],
            'hunter pet' => ['createHunterPetService', WorldOfWarcraft\HunterPet::class],
            'item' => ['createItemService', WorldOfWarcraft\Item::class],
            'item appearance' => ['createItemAppearanceService', WorldOfWarcraft\ItemAppearance::class],
            'journal' => ['createJournalService', WorldOfWarcraft\Journal::class],
            'media' => ['createMediaService', WorldOfWarcraft\Media::class],
            'modified crafting' => ['createModifiedCraftingService', WorldOfWarcraft\ModifiedCrafting::class],
            'mount' => ['createMountService', WorldOfWarcraft\Mount::class],
            'mythic plus' => ['createMythicPlusService', WorldOfWarcraft\MythicPlus::class],
            'neighborhood' => ['createNeighborhoodService', WorldOfWarcraft\Neighborhood::class],
            'pet' => ['createPetService', WorldOfWarcraft\Pet::class],
            'playable class' => ['createPlayableClassService', WorldOfWarcraft\PlayableClass::class],
            'playable race' => ['createPlayableRaceService', WorldOfWarcraft\PlayableRace::class],
            'power type' => ['createPowerTypeService', WorldOfWarcraft\PowerType::class],
            'profession' => ['createProfessionService', WorldOfWarcraft\Profession::class],
            'pvp' => ['createPvpService', WorldOfWarcraft\Pvp::class],
            'quest' => ['createQuestService', WorldOfWarcraft\Quest::class],
            'realm' => ['createRealmService', WorldOfWarcraft\Realm::class],
            'reputation' => ['createReputationService', WorldOfWarcraft\Reputation::class],
            'room' => ['createRoomService', WorldOfWarcraft\Room::class],
            'soulbind' => ['createSoulbindService', WorldOfWarcraft\Soulbind::class],
            'specialization' => ['createSpecializationService', WorldOfWarcraft\Specialization::class],
            'spell' => ['createSpellService', WorldOfWarcraft\Spell::class],
            'statistics' => ['createStatisticsService', WorldOfWarcraft\Statistics::class],
            'talent' => ['createTalentService', WorldOfWarcraft\Talent::class],
            'tech talent' => ['createTechTalentService', WorldOfWarcraft\TechTalent::class],
            'title' => ['createTitleService', WorldOfWarcraft\Title::class],
            'toy' => ['createToyService', WorldOfWarcraft\Toy::class],
            'transmog' => ['createTransmogService', WorldOfWarcraft\Transmog::class],
            'wow token' => ['createWowTokenService', WorldOfWarcraft\WowToken::class],
        ];
    }

    /**
     * Checks that each factory method builds the matching service.
     *
     * @param string $method the factory method to call
     * @param class-string $expectedClass the service class it should return
     * @return void
     */
    #[DataProvider('serviceProvider')]
    public function testCreatesService(string $method, string $expectedClass): void
    {
        $service = (new ServiceFactory('client-id', 'client-secret'))->$method();

        $this->assertInstanceOf($expectedClass, $service);
    }

    /**
     * Checks that PHP keeps the client secret out of stack traces, which can end up in an app's logs.
     *
     * @param class-string $class a class whose constructor takes the secret
     * @return void
     */
    #[TestWith([ServiceFactory::class])]
    #[TestWith([OAuth\TokenProvider::class])]
    public function testHidesTheClientSecretInStackTraces(string $class): void
    {
        $parameter = new ReflectionParameter([$class, '__construct'], 'clientSecret');

        $this->assertCount(1, $parameter->getAttributes(SensitiveParameter::class));
    }

    /**
     * Checks that a second factory gets game data from the response cache, without asking for a token or the data.
     *
     * @return void
     */
    public function testReusesCachedGameData(): void
    {
        $responseCache = new ResponseCache(new ArrayCache());
        $first = $this->factoryReturning(['{"access_token": "abc", "expires_in": 86399}', '{"id": 1}'], $responseCache);
        $second = $this->factoryReturning([], $responseCache);

        $this->assertSame(['id' => 1], $first->createItemService()->get(1));
        $this->assertSame(['id' => 1], $first->createItemService()->get(1));
        $this->assertSame(['id' => 1], $second->createItemService()->get(1));
    }

    /**
     * Checks that a character's data is requested every time, even with a response cache.
     *
     * @return void
     */
    public function testDoesNotCacheCharacters(): void
    {
        $factory = $this->factoryReturning(
            ['{"access_token": "abc", "expires_in": 86399}', '{"pets": 1}', '{"pets": 2}'],
            new ResponseCache(new ArrayCache())
        );
        $pets = $factory->createPetService();

        $this->assertSame(['pets' => 1], $pets->forCharacter('thrall', 'area-52'));
        $this->assertSame(['pets' => 2], $pets->forCharacter('thrall', 'area-52'));
    }

    /**
     * Checks that game data is requested every time without a response cache, even when tokens are cached.
     *
     * @return void
     */
    public function testDoesNotCacheGameDataByDefault(): void
    {
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, [], '{"access_token": "abc", "expires_in": 86399}'),
            new Response(200, [], '{"id": 1}'),
            new Response(200, [], '{"id": 2}'),
        ]));
        $client = new Client(['handler' => $stack]);
        $items = (new ServiceFactory('id', 'secret', new ArrayCache(), httpClient: $client))->createItemService();

        $this->assertSame(['id' => 1], $items->get(1));
        $this->assertSame(['id' => 2], $items->get(1));
    }

    /**
     * Checks that api and OAuth requests use the default timeouts when none are given.
     *
     * @return void
     */
    public function testUsesDefaultTimeouts(): void
    {
        $factory = new ServiceFactory('client-id', 'client-secret');

        $this->assertSame([10.0, 5.0], $this->timeouts($this->apiClient($factory)));
        $this->assertSame([10.0, 5.0], $this->timeouts($this->oauthClient($factory)));
    }

    /**
     * Checks that the given timeouts reach both the api and OAuth requests.
     *
     * @return void
     */
    public function testUsesGivenTimeouts(): void
    {
        $factory = new ServiceFactory('client-id', 'client-secret', timeout: 30.0, connectTimeout: 2.0);

        $this->assertSame([30.0, 2.0], $this->timeouts($this->apiClient($factory)));
        $this->assertSame([30.0, 2.0], $this->timeouts($this->oauthClient($factory)));
    }

    /**
     * Checks that a timeout of 0, which Guzzle treats as no timeout, is rejected.
     *
     * @return void
     */
    public function testRejectsZeroTimeout(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ServiceFactory('client-id', 'client-secret', timeout: 0.0);
    }

    /**
     * Checks that a given client is used for both api and OAuth requests.
     *
     * @return void
     */
    public function testUsesGivenClient(): void
    {
        $client = new Client();
        $factory = new ServiceFactory('client-id', 'client-secret', httpClient: $client);

        $this->assertSame($client, $this->apiClient($factory));
        $this->assertSame($client, $this->oauthClient($factory));
    }

    /**
     * Checks that the OAuth and api requests go through the given client's middleware.
     *
     * @return void
     */
    public function testSendsRequestsThroughGivenClient(): void
    {
        /** @var list<RequestInterface> $requests */
        $requests = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, [], '{"access_token": "abc", "expires_in": 86399}'),
            new Response(200, [], '{"realms": []}'),
        ]));
        $stack->push(Middleware::tap(static function (RequestInterface $request) use (&$requests): void {
            $requests[] = $request;
        }));

        $factory = new ServiceFactory('client-id', 'client-secret', httpClient: new Client(['handler' => $stack]));
        $realms = $factory->createRealmService()->index(Region::Us);

        $this->assertSame(['realms' => []], $realms);
        $this->assertCount(2, $requests);
        $this->assertSame('POST', $requests[0]->getMethod());
        $this->assertSame('https://oauth.battle.net/token', (string) $requests[0]->getUri());
        $this->assertSame('GET', $requests[1]->getMethod());
        $this->assertStringStartsWith(
            'https://us.api.blizzard.com/data/wow/realm/index?',
            (string) $requests[1]->getUri()
        );
        $this->assertSame('Bearer abc', $requests[1]->getHeaderLine('Authorization'));
    }

    /**
     * Checks that api and OAuth requests aren't retried unless retries are turned on.
     *
     * @return void
     */
    public function testDoesNotRetryByDefault(): void
    {
        $factory = new ServiceFactory('client-id', 'client-secret');

        $this->assertSame(0, $this->retryPolicyOf($this->apiAdapter($factory))->maxRetries());
        $this->assertSame(0, $this->retryPolicyOf($this->oauthAdapter($factory))->maxRetries());
    }

    /**
     * Checks that the given number of retries reaches both the api and OAuth requests.
     *
     * @return void
     */
    public function testUsesGivenMaxRetries(): void
    {
        $factory = new ServiceFactory('client-id', 'client-secret', maxRetries: 3);

        $this->assertSame(3, $this->retryPolicyOf($this->apiAdapter($factory))->maxRetries());
        $this->assertSame(3, $this->retryPolicyOf($this->oauthAdapter($factory))->maxRetries());
    }

    /**
     * Checks that a negative number of retries is rejected.
     *
     * @return void
     */
    public function testRejectsNegativeMaxRetries(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ServiceFactory('client-id', 'client-secret', maxRetries: -1);
    }

    /**
     * Lists a call to every service method with the kind of namespace it should use.
     *
     * @return array<string, array{Closure(ServiceFactory): array<mixed>, string}>
     */
    public static function requestProvider(): array
    {
        return [
            'account' => [
                static function (ServiceFactory $f): array {
                    $account = $f->createAccountService();

                    return $account->characters($account->token('code', 'uri'));
                },
                'profile',
            ],
            'achievements' => [
                static fn (ServiceFactory $f): array => $f->createAchievementService()->forCharacter('a', 'b'),
                'profile',
            ],
            'achievement statistics' => [
                static fn (ServiceFactory $f): array => $f->createAchievementService()->statisticsForCharacter('a', 'b'),
                'profile',
            ],
            'character' => [
                static fn (ServiceFactory $f): array => $f->createCharacterService()->forCharacter('a', 'b'),
                'profile',
            ],
            'character status' => [
                static fn (ServiceFactory $f): array => $f->createCharacterService()->statusForCharacter('a', 'b'),
                'profile',
            ],
            'character media' => [
                static fn (ServiceFactory $f): array => $f->createCharacterMediaService()->forCharacter('a', 'b'),
                'profile',
            ],
            'encounters' => [
                static fn (ServiceFactory $f): array => $f->createEncounterService()->forCharacter('a', 'b'),
                'profile',
            ],
            'dungeons' => [
                static fn (ServiceFactory $f): array => $f->createEncounterService()->dungeonsForCharacter('a', 'b'),
                'profile',
            ],
            'raids' => [
                static fn (ServiceFactory $f): array => $f->createEncounterService()->raidsForCharacter('a', 'b'),
                'profile',
            ],
            'equipment' => [
                static fn (ServiceFactory $f): array => $f->createEquipmentService()->forCharacter('a', 'b'),
                'profile',
            ],
            'faction index' => [
                static fn (ServiceFactory $f): array => $f->createFactionService()->index(),
                'static',
            ],
            'faction' => [static fn (ServiceFactory $f): array => $f->createFactionService()->get(1), 'static'],
            'item' => [static fn (ServiceFactory $f): array => $f->createItemService()->get(1), 'static'],
            'item media' => [static fn (ServiceFactory $f): array => $f->createItemService()->media(1), 'static'],
            'mounts' => [
                static fn (ServiceFactory $f): array => $f->createMountService()->forCharacter('a', 'b'),
                'profile',
            ],
            'mythic plus' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->forCharacter('a', 'b'),
                'profile',
            ],
            'pets' => [
                static fn (ServiceFactory $f): array => $f->createPetService()->forCharacter('a', 'b'),
                'profile',
            ],
            'realm index' => [static fn (ServiceFactory $f): array => $f->createRealmService()->index(), 'dynamic'],
            'reputation tier index' => [
                static fn (ServiceFactory $f): array => $f->createReputationService()->tierIndex(),
                'static',
            ],
            'reputation tier' => [
                static fn (ServiceFactory $f): array => $f->createReputationService()->tier(1),
                'static',
            ],
            'reputations' => [
                static fn (ServiceFactory $f): array => $f->createReputationService()->forCharacter('a', 'b'),
                'profile',
            ],
            'specializations' => [
                static fn (ServiceFactory $f): array => $f->createSpecializationService()->forCharacter('a', 'b'),
                'profile',
            ],
            'statistics' => [
                static fn (ServiceFactory $f): array => $f->createStatisticsService()->forCharacter('a', 'b'),
                'profile',
            ],
            'appearance' => [
                static fn (ServiceFactory $f): array => $f->createAppearanceService()->forCharacter('a', 'b'),
                'profile',
            ],
            'collection index' => [
                static fn (ServiceFactory $f): array => $f->createCollectionService()->forCharacter('a', 'b'),
                'profile',
            ],
            'decor collection' => [
                static fn (ServiceFactory $f): array => $f->createDecorService()->forCharacter('a', 'b'),
                'profile',
            ],
            'heirloom collection' => [
                static fn (ServiceFactory $f): array => $f->createHeirloomService()->forCharacter('a', 'b'),
                'profile',
            ],
            'guild' => [
                static fn (ServiceFactory $f): array => $f->createGuildService()->get('a', 'b'),
                'profile',
            ],
            'guild achievements' => [
                static fn (ServiceFactory $f): array => $f->createGuildService()->achievements('a', 'b'),
                'profile',
            ],
            'guild activity' => [
                static fn (ServiceFactory $f): array => $f->createGuildService()->activity('a', 'b'),
                'profile',
            ],
            'guild roster' => [
                static fn (ServiceFactory $f): array => $f->createGuildService()->roster('a', 'b'),
                'profile',
            ],
            'guild crest index' => [
                static fn (ServiceFactory $f): array => $f->createGuildCrestService()->index(),
                'static',
            ],
            'guild crest border' => [
                static fn (ServiceFactory $f): array => $f->createGuildCrestService()->borderMedia(1),
                'static',
            ],
            'guild crest emblem' => [
                static fn (ServiceFactory $f): array => $f->createGuildCrestService()->emblemMedia(1),
                'static',
            ],
            'hunter pets' => [
                static fn (ServiceFactory $f): array => $f->createHunterPetService()->forCharacter('a', 'b'),
                'profile',
            ],
            'professions' => [
                static fn (ServiceFactory $f): array => $f->createProfessionService()->forCharacter('a', 'b'),
                'profile',
            ],
            'pvp summary' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->forCharacter('a', 'b'),
                'profile',
            ],
            'pvp bracket' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->bracketForCharacter('a', 'b', '3v3'),
                'profile',
            ],
            'quests' => [
                static fn (ServiceFactory $f): array => $f->createQuestService()->forCharacter('a', 'b'),
                'profile',
            ],
            'completed quests' => [
                static fn (ServiceFactory $f): array => $f->createQuestService()->completedForCharacter('a', 'b'),
                'profile',
            ],
            'soulbinds' => [
                static fn (ServiceFactory $f): array => $f->createSoulbindService()->forCharacter('a', 'b'),
                'profile',
            ],
            'titles' => [
                static fn (ServiceFactory $f): array => $f->createTitleService()->forCharacter('a', 'b'),
                'profile',
            ],
            'toy collection' => [
                static fn (ServiceFactory $f): array => $f->createToyService()->forCharacter('a', 'b'),
                'profile',
            ],
            'transmog collection' => [
                static fn (ServiceFactory $f): array => $f->createTransmogService()->forCharacter('a', 'b'),
                'profile',
            ],
            'playable class index' => [
                static fn (ServiceFactory $f): array => $f->createPlayableClassService()->index(),
                'static',
            ],
            'playable class get' => [
                static fn (ServiceFactory $f): array => $f->createPlayableClassService()->get(1),
                'static',
            ],
            'playable class media' => [
                static fn (ServiceFactory $f): array => $f->createPlayableClassService()->media(1),
                'static',
            ],
            'playable class pvp talent slots' => [
                static fn (ServiceFactory $f): array => $f->createPlayableClassService()->pvpTalentSlots(1),
                'static',
            ],
            'playable race index' => [
                static fn (ServiceFactory $f): array => $f->createPlayableRaceService()->index(),
                'static',
            ],
            'playable race get' => [
                static fn (ServiceFactory $f): array => $f->createPlayableRaceService()->get(1),
                'static',
            ],
            'power type index' => [
                static fn (ServiceFactory $f): array => $f->createPowerTypeService()->index(),
                'static',
            ],
            'power type get' => [
                static fn (ServiceFactory $f): array => $f->createPowerTypeService()->get(1),
                'static',
            ],
            'talent index' => [
                static fn (ServiceFactory $f): array => $f->createTalentService()->index(),
                'static',
            ],
            'talent get' => [
                static fn (ServiceFactory $f): array => $f->createTalentService()->get(1),
                'static',
            ],
            'talent pvp index' => [
                static fn (ServiceFactory $f): array => $f->createTalentService()->pvpIndex(),
                'static',
            ],
            'talent pvp' => [
                static fn (ServiceFactory $f): array => $f->createTalentService()->pvp(1),
                'static',
            ],
            'talent tree index' => [
                static fn (ServiceFactory $f): array => $f->createTalentService()->treeIndex(),
                'static',
            ],
            'talent tree' => [
                static fn (ServiceFactory $f): array => $f->createTalentService()->tree(1),
                'static',
            ],
            'talent tree for specialization' => [
                static fn (ServiceFactory $f): array => $f->createTalentService()->treeForSpecialization(1, 2),
                'static',
            ],
            'specialization index' => [
                static fn (ServiceFactory $f): array => $f->createSpecializationService()->index(),
                'static',
            ],
            'specialization get' => [
                static fn (ServiceFactory $f): array => $f->createSpecializationService()->get(1),
                'static',
            ],
            'specialization media' => [
                static fn (ServiceFactory $f): array => $f->createSpecializationService()->media(1),
                'static',
            ],
            'title index' => [
                static fn (ServiceFactory $f): array => $f->createTitleService()->index(),
                'static',
            ],
            'title get' => [
                static fn (ServiceFactory $f): array => $f->createTitleService()->get(1),
                'static',
            ],
            'achievement index' => [
                static fn (ServiceFactory $f): array => $f->createAchievementService()->index(),
                'static',
            ],
            'achievement get' => [
                static fn (ServiceFactory $f): array => $f->createAchievementService()->get(1),
                'static',
            ],
            'achievement media' => [
                static fn (ServiceFactory $f): array => $f->createAchievementService()->media(1),
                'static',
            ],
            'achievement category index' => [
                static fn (ServiceFactory $f): array => $f->createAchievementService()->categoryIndex(),
                'static',
            ],
            'achievement category' => [
                static fn (ServiceFactory $f): array => $f->createAchievementService()->category(1),
                'static',
            ],
            'heirloom index' => [
                static fn (ServiceFactory $f): array => $f->createHeirloomService()->index(),
                'static',
            ],
            'heirloom get' => [
                static fn (ServiceFactory $f): array => $f->createHeirloomService()->get(1),
                'static',
            ],
            'mount index' => [
                static fn (ServiceFactory $f): array => $f->createMountService()->index(),
                'static',
            ],
            'mount get' => [
                static fn (ServiceFactory $f): array => $f->createMountService()->get(1),
                'static',
            ],
            'pet index' => [
                static fn (ServiceFactory $f): array => $f->createPetService()->index(),
                'static',
            ],
            'pet get' => [
                static fn (ServiceFactory $f): array => $f->createPetService()->get(1),
                'static',
            ],
            'pet media' => [
                static fn (ServiceFactory $f): array => $f->createPetService()->media(1),
                'static',
            ],
            'pet ability index' => [
                static fn (ServiceFactory $f): array => $f->createPetService()->abilityIndex(),
                'static',
            ],
            'pet ability' => [
                static fn (ServiceFactory $f): array => $f->createPetService()->ability(1),
                'static',
            ],
            'pet ability media' => [
                static fn (ServiceFactory $f): array => $f->createPetService()->abilityMedia(1),
                'static',
            ],
            'toy index' => [
                static fn (ServiceFactory $f): array => $f->createToyService()->index(),
                'static',
            ],
            'toy get' => [
                static fn (ServiceFactory $f): array => $f->createToyService()->get(1),
                'static',
            ],
            'item class index' => [
                static fn (ServiceFactory $f): array => $f->createItemService()->classIndex(),
                'static',
            ],
            'item class' => [
                static fn (ServiceFactory $f): array => $f->createItemService()->class(1),
                'static',
            ],
            'item subclass' => [
                static fn (ServiceFactory $f): array => $f->createItemService()->subclass(1, 1),
                'static',
            ],
            'item set index' => [
                static fn (ServiceFactory $f): array => $f->createItemService()->setIndex(),
                'static',
            ],
            'item set' => [
                static fn (ServiceFactory $f): array => $f->createItemService()->set(1),
                'static',
            ],
            'creature get' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->get(1),
                'static',
            ],
            'creature display media' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->displayMedia(1),
                'static',
            ],
            'creature family index' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->familyIndex(),
                'static',
            ],
            'creature family' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->family(1),
                'static',
            ],
            'creature family media' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->familyMedia(1),
                'static',
            ],
            'creature type index' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->typeIndex(),
                'static',
            ],
            'creature type' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->type(1),
                'static',
            ],
            'spell get' => [
                static fn (ServiceFactory $f): array => $f->createSpellService()->get(1),
                'static',
            ],
            'spell media' => [
                static fn (ServiceFactory $f): array => $f->createSpellService()->media(1),
                'static',
            ],
            'item search' => [
                static fn (ServiceFactory $f): array => $f->createItemService()->search(),
                'static',
            ],
            'creature search' => [
                static fn (ServiceFactory $f): array => $f->createCreatureService()->search(),
                'static',
            ],
            'spell search' => [
                static fn (ServiceFactory $f): array => $f->createSpellService()->search(),
                'static',
            ],
            'mount search' => [
                static fn (ServiceFactory $f): array => $f->createMountService()->search(),
                'static',
            ],
            'realm search' => [
                static fn (ServiceFactory $f): array => $f->createRealmService()->search(),
                'dynamic',
            ],
            'mythic plus season' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->seasonForCharacter('a', 'b', 1),
                'profile',
            ],
            'mythic plus index' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->index(),
                'dynamic',
            ],
            'mythic plus affix index' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->affixIndex(),
                'static',
            ],
            'mythic plus affix' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->affix(1),
                'static',
            ],
            'mythic plus affix media' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->affixMedia(1),
                'static',
            ],
            'mythic plus dungeon index' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->dungeonIndex(),
                'dynamic',
            ],
            'mythic plus dungeon' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->dungeon(1),
                'dynamic',
            ],
            'mythic plus period index' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->periodIndex(),
                'dynamic',
            ],
            'mythic plus period' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->period(1),
                'dynamic',
            ],
            'mythic plus season index' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->seasonIndex(),
                'dynamic',
            ],
            'mythic plus season game data' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->season(1),
                'dynamic',
            ],
            'mythic plus leaderboard index' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->leaderboardIndex(1),
                'dynamic',
            ],
            'mythic plus leaderboard' => [
                static fn (ServiceFactory $f): array => $f->createMythicPlusService()->leaderboard(1, 1, 1),
                'dynamic',
            ],
            'pvp season index' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->seasonIndex(),
                'dynamic',
            ],
            'pvp season' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->season(1),
                'dynamic',
            ],
            'pvp leaderboard index' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->leaderboardIndex(1),
                'dynamic',
            ],
            'pvp leaderboard' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->leaderboard(1, 'a'),
                'dynamic',
            ],
            'pvp rewards' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->rewards(1),
                'dynamic',
            ],
            'pvp tier index' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->tierIndex(),
                'static',
            ],
            'pvp tier' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->tier(1),
                'static',
            ],
            'pvp tier media' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->tierMedia(1),
                'static',
            ],
            'realm' => [
                static fn (ServiceFactory $f): array => $f->createRealmService()->get('a'),
                'dynamic',
            ],
            'connected realm index' => [
                static fn (ServiceFactory $f): array => $f->createConnectedRealmService()->index(),
                'dynamic',
            ],
            'connected realm' => [
                static fn (ServiceFactory $f): array => $f->createConnectedRealmService()->get(1),
                'dynamic',
            ],
            'connected realm search' => [
                static fn (ServiceFactory $f): array => $f->createConnectedRealmService()->search(),
                'dynamic',
            ],
            'auctions' => [
                static fn (ServiceFactory $f): array => $f->createAuctionService()->forConnectedRealm(1),
                'dynamic',
            ],
            'commodities' => [
                static fn (ServiceFactory $f): array => $f->createAuctionService()->commodities(),
                'dynamic',
            ],
            'auction house index' => [
                static fn (ServiceFactory $f): array => $f->createAuctionService()->houseIndex(1),
                'dynamic',
            ],
            'auction house' => [
                static fn (ServiceFactory $f): array => $f->createAuctionService()->house(1, 2),
                'dynamic',
            ],
            'wow token' => [
                static fn (ServiceFactory $f): array => $f->createWowTokenService()->index(),
                'dynamic',
            ],
            'fixture index' => [
                static fn (ServiceFactory $f): array => $f->createFixtureService()->index(),
                'static',
            ],
            'fixture get' => [
                static fn (ServiceFactory $f): array => $f->createFixtureService()->get(1),
                'static',
            ],
            'fixture search' => [
                static fn (ServiceFactory $f): array => $f->createFixtureService()->search(),
                'static',
            ],
            'fixture hook index' => [
                static fn (ServiceFactory $f): array => $f->createFixtureHookService()->index(),
                'static',
            ],
            'fixture hook get' => [
                static fn (ServiceFactory $f): array => $f->createFixtureHookService()->get(1),
                'static',
            ],
            'fixture hook search' => [
                static fn (ServiceFactory $f): array => $f->createFixtureHookService()->search(),
                'static',
            ],
            'room index' => [
                static fn (ServiceFactory $f): array => $f->createRoomService()->index(),
                'static',
            ],
            'room get' => [
                static fn (ServiceFactory $f): array => $f->createRoomService()->get(1),
                'static',
            ],
            'room search' => [
                static fn (ServiceFactory $f): array => $f->createRoomService()->search(),
                'static',
            ],
            'house for character' => [
                static fn (ServiceFactory $f): array => $f->createHouseService()->forCharacter('a', 'a', 1),
                'profile',
            ],
            'neighborhood map index' => [
                static fn (ServiceFactory $f): array => $f->createNeighborhoodService()->mapIndex(),
                'dynamic',
            ],
            'neighborhood map' => [
                static fn (ServiceFactory $f): array => $f->createNeighborhoodService()->map(1),
                'dynamic',
            ],
            'neighborhood get' => [
                static fn (ServiceFactory $f): array => $f->createNeighborhoodService()->get(1, 1),
                'dynamic',
            ],
            'item appearance get' => [
                static fn (ServiceFactory $f): array => $f->createItemAppearanceService()->get(1),
                'static',
            ],
            'item appearance set index' => [
                static fn (ServiceFactory $f): array => $f->createItemAppearanceService()->setIndex(),
                'static',
            ],
            'item appearance set' => [
                static fn (ServiceFactory $f): array => $f->createItemAppearanceService()->set(1),
                'static',
            ],
            'item appearance slot index' => [
                static fn (ServiceFactory $f): array => $f->createItemAppearanceService()->slotIndex(),
                'static',
            ],
            'item appearance slot' => [
                static fn (ServiceFactory $f): array => $f->createItemAppearanceService()->slot('a'),
                'static',
            ],
            'item appearance search' => [
                static fn (ServiceFactory $f): array => $f->createItemAppearanceService()->search(),
                'static',
            ],
            'tech talent index' => [
                static fn (ServiceFactory $f): array => $f->createTechTalentService()->index(),
                'static',
            ],
            'tech talent get' => [
                static fn (ServiceFactory $f): array => $f->createTechTalentService()->get(1),
                'static',
            ],
            'tech talent media' => [
                static fn (ServiceFactory $f): array => $f->createTechTalentService()->media(1),
                'static',
            ],
            'tech talent tree index' => [
                static fn (ServiceFactory $f): array => $f->createTechTalentService()->treeIndex(),
                'static',
            ],
            'tech talent tree' => [
                static fn (ServiceFactory $f): array => $f->createTechTalentService()->tree(1),
                'static',
            ],
            'media search' => [
                static fn (ServiceFactory $f): array => $f->createMediaService()->search(),
                'static',
            ],
            'hall of fame get' => [
                static fn (ServiceFactory $f): array => $f->createHallOfFameService()->get('a', 'a'),
                'dynamic',
            ],
            'decor index' => [
                static fn (ServiceFactory $f): array => $f->createDecorService()->index(),
                'static',
            ],
            'decor get' => [
                static fn (ServiceFactory $f): array => $f->createDecorService()->get(1),
                'static',
            ],
            'decor search' => [
                static fn (ServiceFactory $f): array => $f->createDecorService()->search(),
                'static',
            ],
            'pvp region index' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->regionIndex(),
                'dynamic',
            ],
            'pvp region season index' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->regionSeasonIndex(1),
                'dynamic',
            ],
            'pvp region season' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->regionSeason(1, 1),
                'dynamic',
            ],
            'pvp region leaderboard index' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->regionLeaderboardIndex(1, 1),
                'dynamic',
            ],
            'pvp region leaderboard' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->regionLeaderboard(1, 1, 'a'),
                'dynamic',
            ],
            'pvp region rewards' => [
                static fn (ServiceFactory $f): array => $f->createPvpService()->regionRewards(1, 1),
                'dynamic',
            ],
            'game region index' => [
                static fn (ServiceFactory $f): array => $f->createGameRegionService()->index(),
                'dynamic',
            ],
            'game region' => [
                static fn (ServiceFactory $f): array => $f->createGameRegionService()->get(1),
                'dynamic',
            ],
        ];
    }

    /**
     * Checks that every service sends the factory's game version, and retail's namespace when none is given.
     *
     * @param Closure(ServiceFactory): array<mixed> $call makes one request with a service from the factory
     * @param string $kind the kind of namespace the request should use, e.g. `profile`
     * @return void
     */
    #[DataProvider('requestProvider')]
    public function testServicesUseGameVersion(Closure $call, string $kind): void
    {
        $handler = new MockHandler();
        $client = new Client(['handler' => HandlerStack::create($handler)]);
        $factories = [
            "$kind-us" => new ServiceFactory('id', 'secret', httpClient: $client),
            "$kind-classicann-us" => new ServiceFactory(
                'id',
                'secret',
                httpClient: $client,
                gameVersion: GameVersion::ClassicAnniversary
            ),
        ];

        foreach ($factories as $namespace => $factory) {
            $handler->append(
                new Response(200, [], '{"access_token": "abc", "expires_in": 86399}'),
                new Response(200, [], '{}')
            );
            $call($factory);

            $this->assertSame("namespace=$namespace", $this->lastQuery($handler));
        }
    }

    /**
     * Checks that every service sends the factory's locale, given as a Locale or a string, which isn't checked until 3.0.
     *
     * @param Closure(ServiceFactory): array<mixed> $call makes one request with a service from the factory
     * @param string $kind the kind of namespace the request should use, e.g. `profile`
     * @return void
     */
    #[DataProvider('requestProvider')]
    public function testServicesUseLocale(Closure $call, string $kind): void
    {
        $handler = new MockHandler();
        $client = new Client(['handler' => HandlerStack::create($handler)]);

        foreach (['ko_KR' => Locale::KoKr, 'ko-KR' => 'ko-KR'] as $code => $locale) {
            $handler->append(
                new Response(200, [], '{"access_token": "abc", "expires_in": 86399}'),
                new Response(200, [], '{}')
            );
            $call(new ServiceFactory('id', 'secret', locale: $locale, httpClient: $client));

            $this->assertSame("namespace=$kind-us&locale=$code", $this->lastQuery($handler));
        }
    }

    /**
     * Gets the query of the last request, without the page and page size that searches add.
     *
     * @param MockHandler $handler the handler the request went to
     * @return string
     */
    protected function lastQuery(MockHandler $handler): string
    {
        $query = $handler->getLastRequest()?->getUri()->getQuery() ?? '';

        return str_replace('&_page=1&_pageSize=100', '', $query);
    }

    /**
     * Gets the Guzzle client the factory's api adapter sends requests with.
     *
     * @param ServiceFactory $factory the factory to look inside
     * @return ClientInterface
     */
    protected function apiClient(ServiceFactory $factory): ClientInterface
    {
        return $this->clientOf($this->apiAdapter($factory));
    }

    /**
     * Gets the factory's api adapter.
     *
     * @param ServiceFactory $factory the factory to look inside
     * @return Adapter\GuzzleAdapter
     */
    protected function apiAdapter(ServiceFactory $factory): Adapter\GuzzleAdapter
    {
        $adapter = new ReflectionProperty(ServiceFactory::class, 'apiAdapter')->getValue($factory);
        $this->assertInstanceOf(Adapter\GuzzleAdapter::class, $adapter);

        return $adapter;
    }

    /**
     * Gets the Guzzle client the factory's token provider sends OAuth requests with.
     *
     * @param ServiceFactory $factory the factory to look inside
     * @return ClientInterface
     */
    protected function oauthClient(ServiceFactory $factory): ClientInterface
    {
        return $this->clientOf($this->oauthAdapter($factory));
    }

    /**
     * Gets an adapter built by the factory's token provider for the OAuth server.
     *
     * @param ServiceFactory $factory the factory to look inside
     * @return Adapter\GuzzleAdapter
     */
    protected function oauthAdapter(ServiceFactory $factory): Adapter\GuzzleAdapter
    {
        $tokens = new ReflectionProperty(ServiceFactory::class, 'tokens')->getValue($factory);
        $this->assertInstanceOf(OAuth\TokenProvider::class, $tokens);

        $adapterFactory = new ReflectionProperty(OAuth\TokenProvider::class, 'adapterFactory')->getValue($tokens);
        $this->assertInstanceOf(Closure::class, $adapterFactory);

        $adapter = $adapterFactory('https://oauth.battle.net');
        $this->assertInstanceOf(Adapter\GuzzleAdapter::class, $adapter);

        return $adapter;
    }

    /**
     * Gets the Guzzle client an adapter sends requests with.
     *
     * @param Adapter\GuzzleAdapter $adapter the adapter to look inside
     * @return ClientInterface
     */
    protected function clientOf(Adapter\GuzzleAdapter $adapter): ClientInterface
    {
        $client = new ReflectionProperty(Adapter\GuzzleAdapter::class, 'client')->getValue($adapter);
        $this->assertInstanceOf(ClientInterface::class, $client);

        return $client;
    }

    /**
     * Gets the retry policy an adapter sends requests with.
     *
     * @param Adapter\GuzzleAdapter $adapter the adapter to look inside
     * @return Adapter\RetryPolicy
     */
    protected function retryPolicyOf(Adapter\GuzzleAdapter $adapter): Adapter\RetryPolicy
    {
        $policy = new ReflectionProperty(Adapter\GuzzleAdapter::class, 'retryPolicy')->getValue($adapter);
        $this->assertInstanceOf(Adapter\RetryPolicy::class, $policy);

        return $policy;
    }

    /**
     * Gets a client's total and connect timeouts.
     *
     * @param ClientInterface $client the client to read
     * @return array{mixed, mixed}
     */
    protected function timeouts(ClientInterface $client): array
    {
        $this->assertInstanceOf(Client::class, $client);

        return [$client->getConfig('timeout'), $client->getConfig('connect_timeout')];
    }

    /**
     * Builds a factory whose OAuth and api requests get the given responses in order, and fail once they run out.
     *
     * @param list<string> $bodies the response bodies, as JSON
     * @param ResponseCache $responseCache the response cache to give the factory
     * @return ServiceFactory
     */
    protected function factoryReturning(array $bodies, ResponseCache $responseCache): ServiceFactory
    {
        $responses = array_map(static fn (string $body): Response => new Response(200, [], $body), $bodies);
        $client = new Client(['handler' => HandlerStack::create(new MockHandler($responses))]);

        return new ServiceFactory('client-id', 'client-secret', httpClient: $client, responseCache: $responseCache);
    }
}
