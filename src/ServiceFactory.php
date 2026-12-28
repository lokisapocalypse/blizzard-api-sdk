<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use GuzzleHttp\ClientInterface;
use InvalidArgumentException;
use Psr\SimpleCache\CacheInterface;
use SensitiveParameter;

/**
 * Builds the World of Warcraft api services, which share one api adapter and one token provider.
 */
class ServiceFactory
{
    /** @var Adapter\Adapter connection to the api, sent to each request's region */
    protected Adapter\Adapter $apiAdapter;

    /** @var OAuth\TokenProvider gets and reuses access tokens */
    protected OAuth\TokenProvider $tokens;

    /** @var string|null locale names come back in, e.g. `en_US`, or null for every locale */
    protected ?string $locale;

    /** @var GameVersion version of the game the services get data for */
    protected GameVersion $gameVersion;

    /** @var ResponseCache|null keeps game data responses, or null to request them every time */
    protected ?ResponseCache $responseCache = null;

    /**
     * Set up the shared adapter and token provider.
     *
     * @param string $clientId client id from blizzard
     * @param string $clientSecret secret id from blizzard
     * @param CacheInterface|null $cache somewhere to share tokens between requests, or null to keep them in memory only
     * @param Locale|string|null $locale locale names come back in, or null for an object of every locale. A string, e.g.
     *     `en_US`, is deprecated since 2.5.0 and won't be accepted in 3.0: pass a Locale instead
     * @param float $timeout seconds an api or OAuth request may take in total before it fails, ignored with $httpClient
     * @param float $connectTimeout seconds to wait for a connection to the api or OAuth server, ignored with $httpClient
     * @param ClientInterface|null $httpClient Guzzle client to send api and OAuth requests with, e.g. one with logging
     *     middleware or a proxy, or null for one with the given timeouts
     * @param int $maxRetries how many times to send an api or OAuth request again after a 429 or a temporary server
     *     error, waiting longer each time, or 0 to never retry
     * @param GameVersion $gameVersion version of the game the services get data for
     * @param ResponseCache|null $responseCache keeps game data responses, or null to request them every time
     * @throws InvalidArgumentException if no client is given and either timeout isn't more than 0, or the number of
     *     retries is negative
     */
    public function __construct(
        string $clientId,
        #[SensitiveParameter]
        string $clientSecret,
        ?CacheInterface $cache = null,
        Locale|string|null $locale = null,
        float $timeout = Adapter\GuzzleAdapter::DEFAULT_TIMEOUT,
        float $connectTimeout = Adapter\GuzzleAdapter::DEFAULT_CONNECT_TIMEOUT,
        ?ClientInterface $httpClient = null,
        int $maxRetries = 0,
        GameVersion $gameVersion = GameVersion::Retail,
        ?ResponseCache $responseCache = null
    ) {
        $client = $httpClient ?? Adapter\GuzzleAdapter::createClient($timeout, $connectTimeout);
        $retryPolicy = new Adapter\RetryPolicy($maxRetries);

        $this->apiAdapter = new Adapter\GuzzleAdapter(Region::Us->apiHost(), $client, $retryPolicy);
        $this->tokens = new OAuth\TokenProvider(
            $clientId,
            $clientSecret,
            $cache,
            static fn (string $url): Adapter\Adapter => new Adapter\GuzzleAdapter($url, $client, $retryPolicy)
        );
        $this->locale = $locale instanceof Locale ? $locale->value : $locale;
        $this->gameVersion = $gameVersion;
        $this->responseCache = $responseCache;
    }

    /**
     * Build the account service: Battle.net sign-in, and the signed-in player's characters and collections.
     *
     * @return WorldOfWarcraft\Account
     */
    public function createAccountService(): WorldOfWarcraft\Account
    {
        return $this->create(WorldOfWarcraft\Account::class);
    }

    /**
     * Build the achievement service.
     *
     * @return WorldOfWarcraft\Achievement
     */
    public function createAchievementService(): WorldOfWarcraft\Achievement
    {
        return $this->create(WorldOfWarcraft\Achievement::class);
    }

    /**
     * Build the character appearance service.
     *
     * @return WorldOfWarcraft\Appearance
     */
    public function createAppearanceService(): WorldOfWarcraft\Appearance
    {
        return $this->create(WorldOfWarcraft\Appearance::class);
    }

    /**
     * Build the auction house service.
     *
     * @return WorldOfWarcraft\Auction
     */
    public function createAuctionService(): WorldOfWarcraft\Auction
    {
        return $this->create(WorldOfWarcraft\Auction::class);
    }

    /**
     * Build the azerite essence service.
     *
     * @return WorldOfWarcraft\AzeriteEssence
     */
    public function createAzeriteEssenceService(): WorldOfWarcraft\AzeriteEssence
    {
        return $this->create(WorldOfWarcraft\AzeriteEssence::class);
    }

    /**
     * Build the character profile service.
     *
     * @return WorldOfWarcraft\Character
     */
    public function createCharacterService(): WorldOfWarcraft\Character
    {
        return $this->create(WorldOfWarcraft\Character::class);
    }

    /**
     * Build the character media service.
     *
     * @return WorldOfWarcraft\CharacterMedia
     */
    public function createCharacterMediaService(): WorldOfWarcraft\CharacterMedia
    {
        return $this->create(WorldOfWarcraft\CharacterMedia::class);
    }

    /**
     * Build the collection index service.
     *
     * @return WorldOfWarcraft\Collection
     */
    public function createCollectionService(): WorldOfWarcraft\Collection
    {
        return $this->create(WorldOfWarcraft\Collection::class);
    }

    /**
     * Build the connected realm service.
     *
     * @return WorldOfWarcraft\ConnectedRealm
     */
    public function createConnectedRealmService(): WorldOfWarcraft\ConnectedRealm
    {
        return $this->create(WorldOfWarcraft\ConnectedRealm::class);
    }

    /**
     * Build the covenant service.
     *
     * @return WorldOfWarcraft\Covenant
     */
    public function createCovenantService(): WorldOfWarcraft\Covenant
    {
        return $this->create(WorldOfWarcraft\Covenant::class);
    }

    /**
     * Build the creature service.
     *
     * @return WorldOfWarcraft\Creature
     */
    public function createCreatureService(): WorldOfWarcraft\Creature
    {
        return $this->create(WorldOfWarcraft\Creature::class);
    }

    /**
     * Build the housing decor service.
     *
     * @return WorldOfWarcraft\Decor
     */
    public function createDecorService(): WorldOfWarcraft\Decor
    {
        return $this->create(WorldOfWarcraft\Decor::class);
    }

    /**
     * Build the dungeon and raid encounter service.
     *
     * @return WorldOfWarcraft\Encounter
     */
    public function createEncounterService(): WorldOfWarcraft\Encounter
    {
        return $this->create(WorldOfWarcraft\Encounter::class);
    }

    /**
     * Build the equipment service.
     *
     * @return WorldOfWarcraft\Equipment
     */
    public function createEquipmentService(): WorldOfWarcraft\Equipment
    {
        return $this->create(WorldOfWarcraft\Equipment::class);
    }

    /**
     * Build the faction service.
     *
     * @return WorldOfWarcraft\Faction
     */
    public function createFactionService(): WorldOfWarcraft\Faction
    {
        return $this->create(WorldOfWarcraft\Faction::class);
    }

    /**
     * Build the fixture service.
     *
     * @return WorldOfWarcraft\Fixture
     */
    public function createFixtureService(): WorldOfWarcraft\Fixture
    {
        return $this->create(WorldOfWarcraft\Fixture::class);
    }

    /**
     * Build the fixture hook service.
     *
     * @return WorldOfWarcraft\FixtureHook
     */
    public function createFixtureHookService(): WorldOfWarcraft\FixtureHook
    {
        return $this->create(WorldOfWarcraft\FixtureHook::class);
    }

    /**
     * Build the game region service.
     *
     * @return WorldOfWarcraft\GameRegion
     */
    public function createGameRegionService(): WorldOfWarcraft\GameRegion
    {
        return $this->create(WorldOfWarcraft\GameRegion::class);
    }

    /**
     * Build the guild service.
     *
     * @return WorldOfWarcraft\Guild
     */
    public function createGuildService(): WorldOfWarcraft\Guild
    {
        return $this->create(WorldOfWarcraft\Guild::class);
    }

    /**
     * Build the guild crest service.
     *
     * @return WorldOfWarcraft\GuildCrest
     */
    public function createGuildCrestService(): WorldOfWarcraft\GuildCrest
    {
        return $this->create(WorldOfWarcraft\GuildCrest::class);
    }

    /**
     * Build the hall of fame service.
     *
     * @return WorldOfWarcraft\HallOfFame
     */
    public function createHallOfFameService(): WorldOfWarcraft\HallOfFame
    {
        return $this->create(WorldOfWarcraft\HallOfFame::class);
    }

    /**
     * Build the heirloom service.
     *
     * @return WorldOfWarcraft\Heirloom
     */
    public function createHeirloomService(): WorldOfWarcraft\Heirloom
    {
        return $this->create(WorldOfWarcraft\Heirloom::class);
    }

    /**
     * Build the house service.
     *
     * @return WorldOfWarcraft\House
     */
    public function createHouseService(): WorldOfWarcraft\House
    {
        return $this->create(WorldOfWarcraft\House::class);
    }

    /**
     * Build the hunter pet service.
     *
     * @return WorldOfWarcraft\HunterPet
     */
    public function createHunterPetService(): WorldOfWarcraft\HunterPet
    {
        return $this->create(WorldOfWarcraft\HunterPet::class);
    }

    /**
     * Build the item service.
     *
     * @return WorldOfWarcraft\Item
     */
    public function createItemService(): WorldOfWarcraft\Item
    {
        return $this->create(WorldOfWarcraft\Item::class);
    }

    /**
     * Build the item appearance service.
     *
     * @return WorldOfWarcraft\ItemAppearance
     */
    public function createItemAppearanceService(): WorldOfWarcraft\ItemAppearance
    {
        return $this->create(WorldOfWarcraft\ItemAppearance::class);
    }

    /**
     * Build the dungeon journal service.
     *
     * @return WorldOfWarcraft\Journal
     */
    public function createJournalService(): WorldOfWarcraft\Journal
    {
        return $this->create(WorldOfWarcraft\Journal::class);
    }

    /**
     * Build the media service.
     *
     * @return WorldOfWarcraft\Media
     */
    public function createMediaService(): WorldOfWarcraft\Media
    {
        return $this->create(WorldOfWarcraft\Media::class);
    }

    /**
     * Build the modified crafting service.
     *
     * @return WorldOfWarcraft\ModifiedCrafting
     */
    public function createModifiedCraftingService(): WorldOfWarcraft\ModifiedCrafting
    {
        return $this->create(WorldOfWarcraft\ModifiedCrafting::class);
    }

    /**
     * Build the mount service.
     *
     * @return WorldOfWarcraft\Mount
     */
    public function createMountService(): WorldOfWarcraft\Mount
    {
        return $this->create(WorldOfWarcraft\Mount::class);
    }

    /**
     * Build the Mythic+ service.
     *
     * @return WorldOfWarcraft\MythicPlus
     */
    public function createMythicPlusService(): WorldOfWarcraft\MythicPlus
    {
        return $this->create(WorldOfWarcraft\MythicPlus::class);
    }

    /**
     * Build the neighborhood service.
     *
     * @return WorldOfWarcraft\Neighborhood
     */
    public function createNeighborhoodService(): WorldOfWarcraft\Neighborhood
    {
        return $this->create(WorldOfWarcraft\Neighborhood::class);
    }

    /**
     * Build the battle pet service.
     *
     * @return WorldOfWarcraft\Pet
     */
    public function createPetService(): WorldOfWarcraft\Pet
    {
        return $this->create(WorldOfWarcraft\Pet::class);
    }

    /**
     * Build the playable class service.
     *
     * @return WorldOfWarcraft\PlayableClass
     */
    public function createPlayableClassService(): WorldOfWarcraft\PlayableClass
    {
        return $this->create(WorldOfWarcraft\PlayableClass::class);
    }

    /**
     * Build the playable race service.
     *
     * @return WorldOfWarcraft\PlayableRace
     */
    public function createPlayableRaceService(): WorldOfWarcraft\PlayableRace
    {
        return $this->create(WorldOfWarcraft\PlayableRace::class);
    }

    /**
     * Build the power type service.
     *
     * @return WorldOfWarcraft\PowerType
     */
    public function createPowerTypeService(): WorldOfWarcraft\PowerType
    {
        return $this->create(WorldOfWarcraft\PowerType::class);
    }

    /**
     * Build the profession service.
     *
     * @return WorldOfWarcraft\Profession
     */
    public function createProfessionService(): WorldOfWarcraft\Profession
    {
        return $this->create(WorldOfWarcraft\Profession::class);
    }

    /**
     * Build the PvP service.
     *
     * @return WorldOfWarcraft\Pvp
     */
    public function createPvpService(): WorldOfWarcraft\Pvp
    {
        return $this->create(WorldOfWarcraft\Pvp::class);
    }

    /**
     * Build the quest service.
     *
     * @return WorldOfWarcraft\Quest
     */
    public function createQuestService(): WorldOfWarcraft\Quest
    {
        return $this->create(WorldOfWarcraft\Quest::class);
    }

    /**
     * Build the realm service.
     *
     * @return WorldOfWarcraft\Realm
     */
    public function createRealmService(): WorldOfWarcraft\Realm
    {
        return $this->create(WorldOfWarcraft\Realm::class);
    }

    /**
     * Build the reputation service.
     *
     * @return WorldOfWarcraft\Reputation
     */
    public function createReputationService(): WorldOfWarcraft\Reputation
    {
        return $this->create(WorldOfWarcraft\Reputation::class);
    }

    /**
     * Build the room service.
     *
     * @return WorldOfWarcraft\Room
     */
    public function createRoomService(): WorldOfWarcraft\Room
    {
        return $this->create(WorldOfWarcraft\Room::class);
    }

    /**
     * Build the soulbind service.
     *
     * @return WorldOfWarcraft\Soulbind
     */
    public function createSoulbindService(): WorldOfWarcraft\Soulbind
    {
        return $this->create(WorldOfWarcraft\Soulbind::class);
    }

    /**
     * Build the specialization service.
     *
     * @return WorldOfWarcraft\Specialization
     */
    public function createSpecializationService(): WorldOfWarcraft\Specialization
    {
        return $this->create(WorldOfWarcraft\Specialization::class);
    }

    /**
     * Build the spell service.
     *
     * @return WorldOfWarcraft\Spell
     */
    public function createSpellService(): WorldOfWarcraft\Spell
    {
        return $this->create(WorldOfWarcraft\Spell::class);
    }

    /**
     * Build the combat statistics service.
     *
     * @return WorldOfWarcraft\Statistics
     */
    public function createStatisticsService(): WorldOfWarcraft\Statistics
    {
        return $this->create(WorldOfWarcraft\Statistics::class);
    }

    /**
     * Build the talent service.
     *
     * @return WorldOfWarcraft\Talent
     */
    public function createTalentService(): WorldOfWarcraft\Talent
    {
        return $this->create(WorldOfWarcraft\Talent::class);
    }

    /**
     * Build the tech talent service.
     *
     * @return WorldOfWarcraft\TechTalent
     */
    public function createTechTalentService(): WorldOfWarcraft\TechTalent
    {
        return $this->create(WorldOfWarcraft\TechTalent::class);
    }

    /**
     * Build the title service.
     *
     * @return WorldOfWarcraft\Title
     */
    public function createTitleService(): WorldOfWarcraft\Title
    {
        return $this->create(WorldOfWarcraft\Title::class);
    }

    /**
     * Build the toy service.
     *
     * @return WorldOfWarcraft\Toy
     */
    public function createToyService(): WorldOfWarcraft\Toy
    {
        return $this->create(WorldOfWarcraft\Toy::class);
    }

    /**
     * Build the transmog service.
     *
     * @return WorldOfWarcraft\Transmog
     */
    public function createTransmogService(): WorldOfWarcraft\Transmog
    {
        return $this->create(WorldOfWarcraft\Transmog::class);
    }

    /**
     * Build the WoW Token service.
     *
     * @return WorldOfWarcraft\WowToken
     */
    public function createWowTokenService(): WorldOfWarcraft\WowToken
    {
        return $this->create(WorldOfWarcraft\WowToken::class);
    }

    /**
     * Build a service with the shared adapter, token provider and options.
     *
     * @template T of WorldOfWarcraft\WorldOfWarcraft
     * @param class-string<T> $class the service to build
     * @return T
     */
    private function create(string $class): WorldOfWarcraft\WorldOfWarcraft
    {
        return new $class($this->apiAdapter, $this->tokens, $this->locale, $this->gameVersion, $this->responseCache);
    }
}
