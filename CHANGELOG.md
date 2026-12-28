# Changelog

All notable changes to this package are listed here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow [Semantic Versioning](https://semver.org/). [CONTRIBUTING.md](CONTRIBUTING.md) says what counts as a breaking change.

## [Unreleased]

## [3.0.0] - 2026-12-28

### Changed

- **Breaking:** the constructors of `ServiceFactory` and the services only accept a `Locale` or `null` for the locale. A string, deprecated in 2.5.0, now throws a `TypeError`. Replace `'en_US'` with `Locale::EnUs`, or convert a stored code with `Locale::fromString()`, which throws an `InvalidArgumentException` for a code the API doesn't support, such as `en-US`. Before, the API ignored a code like that and returned every translation. To keep getting every translation, pass `null`. The `BLIZZARD_LOCALE` setting in Laravel hasn't changed.
- **Breaking:** the protected `$locale` property of `ServiceFactory` and the services is a `Locale` or `null` instead of a string. If you extend one of them and use the property, read the code from `$this->locale?->value`, and set it to a `Locale`. If your class declares the property again, change its type to `?Locale`, or PHP stops with a fatal error.

### Removed

- **Breaking:** the constructor in the `Adapter` interface, so your own adapter can take whatever parameters it needs. An adapter written for 2.x still works, unless its constructor has the `#[\Override]` attribute, which you have to remove, or PHP stops with a fatal error. If your code builds an adapter from a class name, such as `new $class($url)`, the interface no longer guarantees that the class takes a URL. `GuzzleAdapter`'s constructor hasn't changed.
- **Breaking:** the method names deprecated in 2.4.0 and 2.5.0. Calling one now stops with a fatal error, so switch to its replacement before you upgrade: they all work in 2.5.0 and later. If you extend a service and override an old name, override the new one instead: the SDK's own method is no longer there to call with `parent::`, and an override with the `#[\Override]` attribute stops PHP with a fatal error.
  - These were only renamed, and the parameters and responses are the same:
    - `CharacterMedia::getMedia()` is now `forCharacter()`
    - `Faction::allFactions()` is now `index()`
    - `Faction::getFaction()` is now `get()`
    - `Item::getById()` is now `get()`
    - `Item::getIcon()` is now `media()`
    - `Mount::getMountsForCharacter()` is now `forCharacter()`
    - `MythicPlus::getProfileForCharacter()` is now `forCharacter()`
    - `Pet::getForCharacter()` is now `forCharacter()`
    - `Realm::getAllRealmsByRegion()` is now `index()`
    - `Reputation::allReputationTiers()` is now `tierIndex()`
    - `Reputation::getForCharacter()` is now `forCharacter()`
    - `Reputation::getReputationTier()` is now `tier()`
  - These work differently:
    - `Account::getCharacters()`: call `token()` with the authorization code, then `characters()` with the token it returns.
    - `TokenProvider::exchangeAuthorizationCode()`: call `userToken()`, which returns an `AccessToken` instead of a string. Its `value()` is the string.

## [2.8.0] - 2026-12-28

### Added

- `Character::forCharacterTyped()`: a character's profile summary as a `CharacterProfile`, whose typed properties your IDE and PHPStan know about, such as `$profile->characterClass->name`. `raw()` on it returns the whole response, and `forCharacter()` still returns an array. If you extend `Character` and your class already has a method with that name, its signature must match, or PHP stops with a fatal error.
- `Realm::getTyped()`: a realm as a `RealmDetails`, with the ID of its connected realm in `connectedRealmId`, so you don't have to take it out of a link. If you extend `Realm` and your class already has a method with that name, its signature must match, or PHP stops with a fatal error.
- `Mount::forCharacterTyped()`: a character's mounts as a `MountCollection`, with the ID and name of each one, and whether the character can use it and has it as a favorite. If you extend `Mount` and your class already has a method with that name, its signature must match, or PHP stops with a fatal error.
- `Item::getTyped()`: an item as an `ItemDetails`, with its quality, level, class, binding and prices. `raw()` on it has the rest, such as its stats. If you extend `Item` and your class already has a method with that name, its signature must match, or PHP stops with a fatal error.

## [2.7.0] - 2026-12-28

### Added

- A Laravel service provider, which Laravel finds by itself. Set `BLIZZARD_CLIENT_ID` and `BLIZZARD_CLIENT_SECRET` in `.env`, and type-hint `ServiceFactory` to get one that keeps its tokens in Laravel's cache. The locale, game version, timeouts, retries and response caching can be set in `.env` too, or in a config file you can publish. If your app already binds `ServiceFactory` with `bind()`, `singleton()` or `instance()` in one of its own service providers, that binding is still used. If it uses `bindIf()` or `singletonIf()`, or has Laravel build the factory from `when(ServiceFactory::class)` or from parameters passed to `make()`, the package's factory is used instead, so switch to `singleton()` or to the `BLIZZARD_*` settings. If your app already has a `config/blizzard.php`, the package's options are added to it, and yours are kept.

### Fixed

- The client secret no longer appears in the arguments of stack traces for errors in the constructors of `ServiceFactory` and `TokenProvider`, such as a timeout of 0. PHP shows `SensitiveParameterValue` instead.

## [2.6.0] - 2026-12-28

### Added

- Game data for professions and quests. If you extend `Profession` or `Quest` and your class already has a method with one of the new names, its signature must match, or PHP stops with a fatal error.
  - `Profession::index()`, `get()` and `media()`: professions and their icons.
  - `Profession::skillTier()`, `recipe()` and `recipeMedia()`: a profession's recipes from one expansion, and each recipe with its icon.
  - `Quest::index()` and `get()`: links to the lists of quests, and one quest.
  - `Quest::categoryIndex()`, `category()`, `areaIndex()`, `area()`, `typeIndex()` and `type()`: quest categories, areas and types, and the quests in each.
- Game data for the dungeon journal, covenants, azerite essences and modified crafting. If you extend `Encounter`, `Soulbind` or `ServiceFactory` and your class already has a method with one of the new names, its signature must match, or PHP stops with a fatal error.
  - `createJournalService()`: expansions with `expansionIndex()` and `expansion()`, and dungeons and raids with `instanceIndex()`, `instance()` and `instanceMedia()`.
  - `Encounter::index()`, `get()`, `search()` and `searchAll()`: the bosses in the dungeon journal.
  - `createCovenantService()`: covenants with `index()`, `get()` and `media()`, and conduits with `conduitIndex()` and `conduit()`.
  - `Soulbind::index()` and `get()`: soulbinds.
  - `createAzeriteEssenceService()`: azerite essences with `index()`, `get()`, `media()` and `search()`.
  - `createModifiedCraftingService()`: links to the lists with `index()`, categories with `categoryIndex()` and `category()`, and reagent slot types with `reagentSlotTypeIndex()` and `reagentSlotType()`.
- Game data for housing, and characters' houses. If you extend `Account`, `Decor` or `ServiceFactory` and your class already has a method with one of the new names, its signature must match, or PHP stops with a fatal error.
  - `Decor::index()`, `get()`, `search()` and `searchAll()`: the housing decor.
  - `createFixtureService()`, `createFixtureHookService()` and `createRoomService()`, each with `index()`, `get()`, `search()` and `searchAll()`: the parts a house is built from.
  - `createNeighborhoodService()`: neighborhood maps with `mapIndex()` and `map()`, and one neighborhood with `get()`.
  - `createHouseService()`: one of a character's houses with `forCharacter()`.
  - `Account::collections()` and `decor()`: links to a player's collections, and the decor they've collected.
- The rest of the game data in Blizzard's documentation. If you extend `Pvp` or `ServiceFactory` and your class already has a method with one of the new names, its signature must match, or PHP stops with a fatal error.
  - `createItemAppearanceService()`: item appearances with `get()`, `search()` and `searchAll()`, sets with `setIndex()` and `set()`, and slots with `slotIndex()` and `slot()`.
  - `createTechTalentService()`: tech talents with `index()`, `get()` and `media()`, and their trees with `treeIndex()` and `tree()`.
  - `createMediaService()`: images of any kind of game data with `search()`.
  - `createHallOfFameService()`: the first guilds to finish a raid on Mythic difficulty with `get()`.
  - `Pvp::regionIndex()`, `regionSeasonIndex()`, `regionSeason()`, `regionLeaderboardIndex()`, `regionLeaderboard()` and `regionRewards()`: PvP seasons by PvP region, which Classic Era uses.

### Fixed

- The README said that `Pvp::leaderboardIndex()`, `leaderboard()` and `rewards()` don't work for Classic. They do for `GameVersion::Classic` and `ClassicAnniversary`, but not for `ClassicEra`.

## [2.5.0] - 2026-12-28

### Added

- Support for WoW Classic, the Classic Anniversary realms, Classic Era and World of Warcraft: Forever. `ServiceFactory` takes an optional `$gameVersion` argument, a `GameVersion` that defaults to `GameVersion::Retail`, and its services get that version's data. Blizzard doesn't have every endpoint for every version: the README lists what's known.
- `Region::profileNamespace()`, `staticNamespace()` and `dynamicNamespace()` take an optional `GameVersion`.
- Battle.net sign-in that keeps the player's token. `Account::authorizeUrl()` builds the sign-in URL, and `Account::token()` exchanges the authorization code for an `AccessToken` with its expiry, which your app can store and use for several requests.
- `Account` methods that take that token: `characters()`, `protectedCharacter()`, `heirlooms()`, `mounts()`, `pets()`, `toys()` and `transmogs()`. If you extend `Account` and your class already has a method with one of the new names, its signature must match the new method's, or PHP stops with a fatal error.
- `TokenProvider::authorizeUrl()` and `TokenProvider::userToken()`, which the `Account` methods use.
- A `Locale` enum of the locales Blizzard supports, which `ServiceFactory` and the services' constructors accept.
- `inLocale()` on every service, which returns a copy that uses another locale, or every locale with `null`. If you extend a service and your class already has a method with that name, its signature must match, or PHP stops with a fatal error.
- Services for more of a character's profile, each built by a new `ServiceFactory` method. If you extend `ServiceFactory` and your class already has a method with one of these names, its signature must match, or PHP stops with a fatal error.
  - `createCharacterService()`: the profile summary with `forCharacter()`, and whether the character is still valid with `statusForCharacter()`.
  - `createAchievementService()`: achievements with `forCharacter()`, and achievement statistics with `statisticsForCharacter()`.
  - `createEncounterService()`: the encounter index with `forCharacter()`, and bosses killed with `dungeonsForCharacter()` and `raidsForCharacter()`.
  - `createQuestService()`: quests in progress with `forCharacter()`, and completed ones with `completedForCharacter()`.
  - `createPvpService()`: the PvP summary with `forCharacter()`, and the rating in one bracket with `bracketForCharacter()`.
  - `createCollectionService()`: an index of the character's collections with `forCharacter()`.
  - `createAppearanceService()`, `createDecorService()`, `createEquipmentService()`, `createHeirloomService()`, `createHunterPetService()`, `createProfessionService()`, `createSoulbindService()`, `createSpecializationService()`, `createStatisticsService()`, `createTitleService()`, `createToyService()` and `createTransmogService()`, each with `forCharacter()`.
- Services for guilds, each built by a new `ServiceFactory` method. The same warning about extending `ServiceFactory` applies.
  - `createGuildService()`: a guild's summary with `get()`, and its `achievements()`, `activity()` and `roster()`. They take the guild's name or its slug.
  - `createGuildCrestService()`: the parts a crest can have with `index()`, and their images with `borderMedia()` and `emblemMedia()`.
- Services for the game data behind characters. The same warning about extending `ServiceFactory` applies to the new `create...Service()` methods.
  - `createPlayableClassService()`: classes with `index()` and `get()`, their icons with `media()`, and their PvP talent slots with `pvpTalentSlots()`.
  - `createPlayableRaceService()` and `createPowerTypeService()`, each with `index()` and `get()`.
  - `createTalentService()`: talents with `index()` and `get()`, PvP talents with `pvpIndex()` and `pvp()`, and talent trees with `treeIndex()`, `tree()` and `treeForSpecialization()`.
  - The specialization and title services also have `index()` and `get()`, and specializations have `media()`.
- Game data for achievements and collections. If you extend `Mount` or `Pet` and your class already has a method with one of the new names, its signature must match, or PHP stops with a fatal error.
  - The achievement, heirloom, mount, pet and toy services have `index()` and `get()`. Achievements and pets also have `media()`, for their icons.
  - `Achievement::categoryIndex()` and `category()`: achievement categories, and the achievements in each.
  - `Pet::abilityIndex()`, `ability()` and `abilityMedia()`: battle pet abilities and their icons.
- Game data for items, creatures and spells. If you extend `Item` or `ServiceFactory` and your class already has a method with one of the new names, its signature must match, or PHP stops with a fatal error.
  - `Item::classIndex()`, `class()` and `subclass()`: item classes, such as weapons, and their subclasses.
  - `Item::setIndex()` and `set()`: item sets, with their items and bonuses.
  - `createCreatureService()`: creatures with `get()`, how creatures and mounts look with `displayMedia()`, creature families with `familyIndex()`, `family()` and `familyMedia()`, and creature types with `typeIndex()` and `type()`.
  - `createSpellService()`: spells with `get()`, and their icons with `media()`.
- Game data for Mythic+, PvP and connected realms. If you extend `MythicPlus`, `Pvp`, `Realm` or `ServiceFactory` and your class already has a method with one of the new names, its signature must match, or PHP stops with a fatal error.
  - `MythicPlus::affixIndex()`, `affix()` and `affixMedia()`: keystone affixes and their icons.
  - `MythicPlus::dungeonIndex()`, `dungeon()`, `seasonIndex()`, `season()`, `periodIndex()` and `period()`: the dungeons, seasons and weekly periods, and `index()`, which links to the lists.
  - `MythicPlus::leaderboardIndex()` and `leaderboard()`: a connected realm's best runs of each dungeon.
  - `Pvp::seasonIndex()`, `season()`, `leaderboardIndex()`, `leaderboard()` and `rewards()`: PvP seasons, with their leaderboards and rewards.
  - `Pvp::tierIndex()`, `tier()` and `tierMedia()`: the PvP rating tiers and their icons.
  - `Realm::get()`: one realm, by its slug, with a link to its connected realm.
  - `createConnectedRealmService()`: connected realms with `index()`, `get()`, `search()` and `searchAll()`.
- Services for auctions, the WoW Token and regions. The same warning about extending `ServiceFactory` applies to the new `create...Service()` methods.
  - `createAuctionService()`: a connected realm's auctions with `forConnectedRealm()`, a region's `commodities()`, and the Anniversary and Classic Era auction houses with `houseIndex()` and `house()`. Blizzard's API currently answers `house()` with a 404.
  - `createWowTokenService()`: the WoW Token's price with `index()`.
  - `createGameRegionService()`: the regions in the game's data with `index()` and `get()`.
- Searches for items, creatures, spells, mounts and realms. `search()` gets one page of results, and `searchAll()` is a generator that gets every result, including those past the 1,000 where Blizzard's own paging stops. If you extend a service and your class already has a `search()`, `searchAll()`, `fetchSearchPage()` or `fetchSearchResults()` method, its signature must match, or PHP stops with a fatal error.
- `MythicPlus::seasonForCharacter()`: a character's best Mythic+ runs in one season. If you extend `MythicPlus` and your class already has a method with that name, its signature must match, or PHP stops with a fatal error.
- Optional caching of game data responses, such as items, factions and realms. Pass `ServiceFactory` a `ResponseCache`, which takes a PSR-16 cache and how long to keep static and dynamic data. Profile responses are never cached. If you extend `ServiceFactory` and your class already has a `$responseCache` property, its type must match, or PHP stops with a fatal error.

### Deprecated

- These still work, but will be removed in 3.0:
  - `Account::getCharacters()`: call `token()` with the authorization code, then `characters()` with the token it returns.
  - `TokenProvider::exchangeAuthorizationCode()`: call `userToken()`, which returns an `AccessToken` instead of a string.
  - Passing the locale as a string: pass a `Locale`, such as `Locale::EnUs`. To convert a stored code, use `Locale::fromString()`, which throws an `InvalidArgumentException` for one Blizzard doesn't support, such as `en-US`. A string passed directly still isn't checked.

### Fixed

- An authorization code the OAuth server rejects with `invalid_grant`, such as one that was already used, throws an `AuthenticationException`, as documented, instead of a plain `BlizzardException`. Its code is still the HTTP status, 400.
- Character names and realm slugs are encoded in request URLs, so one containing `?`, `#`, `/` or `%` can no longer change which endpoint is requested. Pass them unencoded: if you encode names yourself (`%C3%89owyn`), stop, or they'll be encoded twice and the character won't be found. If you extend a service and your class already has a `pathSegment()` method, it must be compatible with the new protected one, or PHP stops with a fatal error.
- A character name or realm of `.` or `..` throws a `NotFoundException`, without sending a request, instead of changing the request's path.
- A token cache that fails with its own exception, such as a `RedisException` when Redis is down, no longer breaks the request. The SDK gets a new token instead.
- Tokens are cached under a shorter key, so they're also kept by PSR-16 caches that reject keys over 64 characters. A token cached by an older version isn't reused, so the first request after upgrading gets a new one.

## [2.4.0] - 2026-12-26

### Added

- Service methods follow one naming convention: `index()`, `get()` and `media()` for game data, and `forCharacter()` for a character's data. The old names are deprecated (see below). If you extend a service class and your class already has a method with one of the new names, its signature must match the new method's, or PHP stops with a fatal error. If you override an old name, override the new one instead: calls to the new name don't go through the old one.

### Deprecated

- These method names still work, but will be removed in 3.0. Only the names changed: the parameters and responses are the same.
  - `Faction::allFactions()` is now `index()`
  - `Faction::getFaction()` is now `get()`
  - `Item::getById()` is now `get()`
  - `Item::getIcon()` is now `media()`
  - `Realm::getAllRealmsByRegion()` is now `index()`
  - `Reputation::allReputationTiers()` is now `tierIndex()`
  - `Reputation::getForCharacter()` is now `forCharacter()`
  - `Reputation::getReputationTier()` is now `tier()`
  - `CharacterMedia::getMedia()` is now `forCharacter()`
  - `Mount::getMountsForCharacter()` is now `forCharacter()`
  - `MythicPlus::getProfileForCharacter()` is now `forCharacter()`
  - `Pet::getForCharacter()` is now `forCharacter()`

### Changed

- `CharacterMedia::getMedia()`, `Mount::getMountsForCharacter()` and `Realm::getAllRealmsByRegion()` (and their new names) default to `Region::Us`, like every other service method, instead of requiring a region. If you extend one of these classes and override its method, add `= Region::Us` to your override's `$region` parameter, or PHP stops with a fatal error.

## [2.3.0] - 2026-10-15

### Added

- `RateLimitException`, a `BlizzardException` subclass thrown for a 429. `getRetryAfter()` returns the seconds from the `Retry-After` header, or `null` if the server didn't send one.
- `ServiceFactory` takes an optional `$maxRetries` argument (default 0) to retry API and OAuth requests after a 429 or a 500, 502, 503 or 504, waiting 0.5 seconds and doubling the wait each time, or as long as `Retry-After` says. A `Retry-After` of more than 10 seconds throws straight away instead of blocking.
- `BlizzardException::getResponseBody()` returns the decoded JSON body of the error response, or `null` if the server didn't respond or the body wasn't JSON.

### Changed

- Exception messages include the error's explanation from the API (`detail`) or OAuth server (`error_description`) when it sends one, e.g. `GET /profile/user/wow returned 403 Forbidden: Account is not linked`.

## [2.2.0] - 2026-10-14

### Added

- `ServiceFactory` takes an optional `$httpClient` argument: a Guzzle `ClientInterface` that both API and OAuth requests are sent with, for adding logging or retry middleware, a proxy or other options. Without one, the SDK builds its own client as before.
- `GuzzleAdapter` accepts any Guzzle `ClientInterface`, not just `Client`.

## [2.1.0] - 2026-10-14

### Added

- `ServiceFactory` takes optional `$timeout` and `$connectTimeout` arguments, in seconds, for API and OAuth requests.

### Fixed

- API and OAuth requests time out after 10 seconds (5 seconds to connect) instead of waiting forever when Blizzard's servers stall. A timed-out request throws a `BlizzardException` with code 0.

## [2.0.0] - 2026-10-13

2.0.0 modernizes the SDK for current PHP and the current Blizzard OAuth flow. Most of it is breaking: see **Upgrading from 1.x** below.

### Upgrading from 1.x

- PHP 8.5 or newer is required (1.x allowed PHP 7.0), along with the `mbstring` extension.
- `ServiceFactory` takes the credentials once, in its constructor, instead of in every `create*Service()` call:

  ```php
  // 1.x
  $factory = new ServiceFactory();
  $realms = $factory->createRealmService($clientId, $clientSecret, $accessToken);

  // 2.0
  $factory = new ServiceFactory($clientId, $clientSecret);
  $realms = $factory->createRealmService();
  ```

  The SDK gets and renews access tokens itself, so there's no access token to pass in.
- Regions are `Region` enum values instead of strings: `$realms->getAllRealmsByRegion(Region::Eu)`. To convert a stored string, use `Region::from(strtolower($region))`.
- Errors throw exceptions instead of returning `false` or an array with `success` and `statusCode`. Catch `Fusani\Blizzard\Exception\BlizzardException`, or `NotFoundException` and `AuthenticationException` for a 404 and a 401.
- Responses no longer include an `access_token` key.

### Added

- `Region` enum for the US, EU, Korea, Taiwan and China regions, each with its own API and OAuth hosts and namespaces.
- `OAuth\TokenProvider`, which gets a client-credentials token on first use and reuses it until it expires. Pass a PSR-16 cache to `ServiceFactory` to share the token between requests.
- An optional `locale` (e.g. `en_US`) on `ServiceFactory`, sent with every request, so names come back as strings instead of every translation.
- `Item` methods take a region (they were US-only), defaulting to `Region::Us`.
- Typed exceptions in `Fusani\Blizzard\Exception`: `BlizzardException`, `AuthenticationException` and `NotFoundException`. The exception code is the HTTP status, or 0 for a connection failure.
- `declare(strict_types=1)` and native types throughout, with PHPStan at level max.
- A README, the MIT license and this changelog.

### Changed

- **Breaking:** requires PHP `^8.5`, `ext-mbstring` and Guzzle `^8.2` (1.x used Guzzle 6).
- **Breaking:** `ServiceFactory` takes `($clientId, $clientSecret, ?CacheInterface $cache = null, ?string $locale = null)`, and its `create*Service()` methods take no arguments.
- **Breaking:** services are built from `(Adapter $apiAdapter, TokenProvider $tokens, ?string $locale = null)`.
- **Breaking:** region parameters take a `Region` instead of a string.
- **Breaking:** `Reputation::getReputationTier()` takes an `int`.
- **Breaking:** a response that isn't valid JSON throws instead of returning an empty array.
- Tokens come from the current OAuth hosts (`oauth.battle.net`, and `oauth.battlenet.com.cn` for China).
- A request that gets a 401 gets a new token and is retried once.
- Character names and realm slugs are lowercased before they're sent, since the profile API returns a 404 for capitalized names.

### Removed

- **Breaking:** `Client`, the top-level `Fusani\Blizzard\WorldOfWarcraft` class and `Adapter\AdapterStub`.
- **Breaking:** `Adapter::put()` and `Adapter::changeBaseUrl()`. The API is read-only, and changing the base URL sent later requests to the wrong region.

### Fixed

- `Mount::getMountsForCharacter()` called the retired Community API. It now calls the profile API's mounts collection.
- An adapter used for one region no longer sends later requests to that region's host.
- `post()` sends its headers, including `Authorization`.

## [1.0.0] - 2024-11-18

Earlier versions have no changelog.

[Unreleased]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/3.0.0...development
[3.0.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.8.0...3.0.0
[2.8.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.7.0...2.8.0
[2.7.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.6.0...2.7.0
[2.6.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.5.0...2.6.0
[2.5.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.4.0...2.5.0
[2.4.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.3.0...2.4.0
[2.3.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.2.0...2.3.0
[2.2.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.1.0...2.2.0
[2.1.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/2.0.0...2.1.0
[2.0.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/compare/1.0.0...2.0.0
[1.0.0]: https://github.com/lokisapocalypse/blizzard-api-sdk/releases/tag/1.0.0
