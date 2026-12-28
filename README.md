# Blizzard API SDK

[![CI](https://github.com/lokisapocalypse/blizzard-api-sdk/actions/workflows/ci.yml/badge.svg?branch=development)](https://github.com/lokisapocalypse/blizzard-api-sdk/actions/workflows/ci.yml)
[![Packagist version](https://img.shields.io/packagist/v/fusani/blizzard)](https://packagist.org/packages/fusani/blizzard)
[![PHP version](https://img.shields.io/packagist/dependency-v/fusani/blizzard/php)](composer.json)
[![License: MIT](https://img.shields.io/packagist/l/fusani/blizzard)](LICENSE)

A PHP client for the [Blizzard Battle.net API](https://community.developer.battle.net/documentation), covering
World of Warcraft characters, items, auctions, mounts, pets, reputations, realms, Mythic+ and PvP.

It gets and renews OAuth tokens for you, works in every region (including China), and throws typed exceptions
when a request fails. Responses come back as the API's JSON, decoded into arrays, and the most-used ones are also
available as [typed objects](#typed-responses).

## Requirements

- PHP 8.5 or newer, with the `mbstring` extension
- A client ID and secret from the [Blizzard developer portal](https://community.developer.battle.net/access/clients)

## Installation

```bash
composer require fusani/blizzard
```

## Usage

Create a `ServiceFactory` with your client credentials, and ask it for the service you need:

```php
use Fusani\Blizzard\Region;
use Fusani\Blizzard\ServiceFactory;

$factory = new ServiceFactory($clientId, $clientSecret);

$realms = $factory->createRealmService()->index(Region::Eu);
```

The services share one HTTP client and one token, so build the factory once and reuse it. In Laravel, the package
does that for you: see [Laravel](#laravel).

### Options

```php
use Fusani\Blizzard\Locale;

$factory = new ServiceFactory($clientId, $clientSecret, $cache, Locale::EnUs);
```

- **`$cache`** (optional): a [PSR-16](https://www.php-fig.org/psr/psr-16/) cache, such as Laravel's or Symfony's.
  Without one, a token lasts only as long as the PHP process. With one, it's shared between requests until it
  expires.
- **`$locale`** (optional): the `Locale` names come back in, such as `Locale::EnUs`. Without one, each name is an
  object holding every translation. See [Locales](#locales).
- **`$timeout`** and **`$connectTimeout`** (optional): how many seconds a request may take in total, and how long to
  wait for a connection, before it fails. They default to 10 and 5 seconds, apply to both API and OAuth requests, and
  must be more than 0. A request that times out throws a `BlizzardException` with code 0.

```php
$factory = new ServiceFactory($clientId, $clientSecret, timeout: 30, connectTimeout: 3);
```

- **`$maxRetries`** (optional): how many times to send a request again after a 429 (too many requests) or a temporary
  server error (500, 502, 503 or 504). It defaults to 0, which never retries. The SDK waits 0.5 seconds before the
  first retry and doubles the wait each time, up to 10 seconds. If the server sends `Retry-After`, the SDK waits that
  long instead, or gives up straight away if it's more than 10 seconds. Other errors, timeouts and connection
  failures are never retried.

```php
$factory = new ServiceFactory($clientId, $clientSecret, maxRetries: 3);
```

- **`$httpClient`** (optional): your own [Guzzle](https://docs.guzzlephp.org/) client, which both API and OAuth
  requests are sent with. Use it to add middleware for logging or retries, a proxy, or other request options. The
  `$timeout` and `$connectTimeout` arguments are ignored when you pass one, and Guzzle's own default is to wait
  forever, so set timeouts on the client yourself.

```php
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\MessageFormatter;
use GuzzleHttp\Middleware;

$stack = HandlerStack::create();
$stack->push(Middleware::log($logger, new MessageFormatter('{method} {uri} {code}')));

$factory = new ServiceFactory($clientId, $clientSecret, httpClient: new Client([
    'handler' => $stack,
    'timeout' => 10,
    'connect_timeout' => 5,
]));
```

The log lines include the URL, but not the client secret, which is sent in the body of OAuth requests. A formatter
that logs request bodies (such as `{req_body}` or `MessageFormatter::DEBUG`) would write the secret to your logs.

- **`$gameVersion`** (optional): the version of the game to get data for. It defaults to `GameVersion::Retail`. See
  [Game versions](#game-versions).
- **`$responseCache`** (optional): a `ResponseCache` that keeps game data, so the same item isn't requested twice.
  Without one, every call goes to the API. See [Caching game data](#caching-game-data).

### Laravel

In a Laravel app, there's no factory to build. Laravel finds the package's service provider by itself, so set your
credentials in `.env`:

```ini
BLIZZARD_CLIENT_ID=your-client-id
BLIZZARD_CLIENT_SECRET=your-client-secret
```

Then type-hint `ServiceFactory` wherever Laravel injects dependencies, such as a controller:

```php
use Fusani\Blizzard\ServiceFactory;
use Illuminate\Http\JsonResponse;

class RealmController
{
    public function index(ServiceFactory $factory): JsonResponse
    {
        return response()->json($factory->createRealmService()->index());
    }
}
```

Tokens are kept in Laravel's cache. Everything else is optional:

| Variable | Default | What it sets |
|---|---|---|
| `BLIZZARD_LOCALE` | every translation | The [locale's](#locales) code, such as `en_US` |
| `BLIZZARD_GAME_VERSION` | `retail` | The [game version](#game-versions): `retail`, `classic`, `classic-anniversary`, `classic-era` or `forever` |
| `BLIZZARD_TIMEOUT` | `10` | `$timeout`, in seconds |
| `BLIZZARD_CONNECT_TIMEOUT` | `5` | `$connectTimeout`, in seconds |
| `BLIZZARD_MAX_RETRIES` | `0` | `$maxRetries` |
| `BLIZZARD_CACHE_STORE` | your default store | The store in `config/cache.php` to keep tokens and responses in |
| `BLIZZARD_CACHE_RESPONSES` | `false` | Whether to [cache game data](#caching-game-data) |
| `BLIZZARD_STATIC_TTL` | `86400` | How long to cache static data, in seconds |
| `BLIZZARD_DYNAMIC_TTL` | `3600` | How long to cache dynamic data, in seconds |

A missing credential or an option that isn't valid throws an `InvalidArgumentException` when the factory is first used.
To change the settings in a config file instead, publish it to `config/blizzard.php`:

```bash
php artisan vendor:publish --tag=blizzard-config
```

For anything the config doesn't cover, such as your own `$httpClient`, bind `ServiceFactory` with `singleton()` in your
`AppServiceProvider`. Your binding replaces the package's, but `singletonIf()` and `bindIf()` don't.

### Caching game data

Most game data, such as items, achievements and mounts, changes only with patches. To keep it in a PSR-16 cache instead
of requesting it every time, pass a `ResponseCache`. It can use the same cache as the tokens:

```php
use Fusani\Blizzard\ResponseCache;

$factory = new ServiceFactory($clientId, $clientSecret, $cache, responseCache: new ResponseCache($cache));
```

| Data | Argument | Kept for |
|---|---|---|
| Static: all other game data | `$staticTtl` | 1 day (86,400 seconds) |
| Dynamic: realms, auctions, the WoW Token, PvP seasons and leaderboards, and Mythic+ except its affixes | `$dynamicTtl` | 1 hour (3,600 seconds) |

Set your own times in seconds, or 0 to not cache that kind of data:

```php
$responseCache = new ResponseCache($cache, staticTtl: 604800, dynamicTtl: 0);
```

Character, guild and account data is never cached, and neither are errors. Each region, game version and locale is cached
separately. If the cache fails, the SDK requests the data from the API instead. After a patch, cached data can be out of
date until it expires, or until you clear the cache.

### Game versions

Every service from a factory gets data for that factory's `GameVersion`, so build one factory for each version you need:

```php
use Fusani\Blizzard\GameVersion;

$classic = new ServiceFactory($clientId, $clientSecret, gameVersion: GameVersion::ClassicAnniversary);

$realms = $classic->createRealmService()->index();
```

| `GameVersion` | Realms | Namespaces |
|---|---|---|
| `Retail` | The current expansion | `static-us` |
| `Classic` | Classic realms that move on through the expansions | `static-classic-us` |
| `ClassicAnniversary` | The 20th anniversary realms (The Burning Crusade in 2026) | `static-classicann-us` |
| `ClassicEra` | Realms that stay on the original game, such as Season of Discovery | `static-classic1x-us` |
| `Forever` | None: World of Warcraft: Forever has no realms | `static-forever-us` |

Blizzard doesn't have every endpoint for every version. One that's missing answers with a 404, which throws a
`NotFoundException`, the same as a character that doesn't exist. This is what answered when we checked between
October and December 2026 (a `?` hasn't been checked, and "Reported" comes from
[a post on Blizzard's forum](https://us.forums.blizzard.com/en/blizzard/t/wow-forever-api-what-works-so-far-plus-a-ts-client/60334),
not our own check):

| Endpoint | `Classic` | `ClassicAnniversary` | `ClassicEra` | `Forever` |
|---|---|---|---|---|
| Account | ? | ? | ? | ? |
| Achievements, heirlooms, mounts, pets and toys (game data) | ? | ? | ? | ? |
| Auctions: `commodities()` | Yes, but empty | No | No | No |
| Auctions: `forConnectedRealm()` | Yes | No | No | ? |
| Auctions: `house()` | ? | No | No | ? |
| Auctions: `houseIndex()` | No | Yes | Yes | ? |
| Azerite essences, covenants, soulbinds and conduits (game data) | No | No | No | Yes, but empty |
| Character achievements, encounters, specializations and statistics | ? | ? | ? | Reported |
| Character appearance, collection index, professions, PvP summary, quests and titles | ? | ? | ? | Reported |
| Character decor, heirlooms, toys and transmogs | ? | ? | ? | ? |
| Character equipment | ? | Yes | ? | Reported |
| Character houses | ? | ? | ? | ? |
| Character hunter pets | ? | ? | ? | Reported missing |
| Character media | ? | Yes | ? | Yes |
| Character mounts | No | No | ? | Yes |
| Character pets | ? | No | ? | Yes |
| Character profile summary | Yes | Yes | ? | Reported |
| Character PvP brackets and soulbinds | ? | ? | ? | ? |
| Character reputations | ? | Yes | ? | Yes |
| Character status | ? | ? | ? | ? |
| Creatures and spells | ? | ? | ? | ? |
| Dungeon journal: expansions, instances and encounters | No | No | No | Yes, but empty |
| Factions and reputation tiers | ? | No | ? | Yes |
| Guild crests | ? | ? | ? | ? |
| Guilds | ? | ? | ? | Reported |
| Housing: decor (game data), fixtures, fixture hooks, rooms and neighborhoods | No | No | No | No |
| Item classes and sets | ? | ? | ? | ? |
| Item appearances | No | No | No | Yes |
| Items | ? | Yes | ? | Yes |
| Media search | Yes | Yes | Yes | Yes |
| Modified crafting | No | No | No | Yes, but empty |
| Mythic+ (character) | ? | ? | ? | Yes, but with no keystone data |
| Mythic+ (game data) | ? | ? | ? | ? |
| Playable classes and races, and power types | ? | ? | ? | ? |
| Professions (game data) | No | No | No | Yes |
| PvP seasons, leaderboards and rewards | Yes | Yes | No | No |
| PvP seasons and leaderboards by PvP region | No | No | Yes | No |
| PvP tiers | No | No | No | Yes, but empty |
| Quests (game data) | No | No | No | Yes |
| Raid hall of fame | No | No | No | No |
| Realm index | Yes | Yes | Yes | No |
| Single realms | Yes | Yes | Yes | ? |
| Connected realms | ? | ? | ? | ? |
| Regions | Yes | Yes | Yes | Yes |
| Searches: azerite essences and encounters | Yes, but empty | Yes, but empty | Yes, but empty | Yes, but empty |
| Searches: everything else | ? | ? | ? | ? |
| Specializations, talents and titles (game data) | ? | ? | ? | ? |
| Tech talents | No | No | No | Yes, but empty |
| WoW Token | Yes | No | No | No |

Classic Era lists its PvP seasons by PvP region, so use `Pvp::regionSeasonIndex()` and the other methods that start with
`region` there. See PvP under [Services](#services).

The Anniversary realms' faction IDs are the same as retail's, so you can get their details from a retail factory. Their
realm index also lists internal realms, whose names start with `PROGWOW`.

In late 2024 and early 2025,
[players reported](https://us.forums.blizzard.com/en/wow/t/era-guild-and-guild-roster-api-no-longer-works/1969144?page=2)
that guilds on all three kinds of Classic realm answered with a 403, which throws a `BlizzardException`. We haven't
checked whether they still do.

A WoW Forever character has a surname instead of a realm. Pass `{name}-{surname}` as the name. The realm is ignored:

```php
$forever = new ServiceFactory($clientId, $clientSecret, gameVersion: GameVersion::Forever);

$standings = $forever->createReputationService()->forCharacter('judgement-judy', '', Region::Eu);
```

Guilds there have no realm either, so it's ignored for them too.

### Locales

Every service from a factory uses that factory's `Locale`. To use another one, `inLocale()` returns a copy of the
service and leaves the original as it was. Pass `null` to get every translation:

```php
use Fusani\Blizzard\Locale;

$items = $factory->createItemService();

$german = $items->inLocale(Locale::DeDe)->get(19019);
$everyLanguage = $items->inLocale(null)->get(19019);
```

| `Locale` | Code | Language |
|---|---|---|
| `EnUs` | `en_US` | English (United States) |
| `EsMx` | `es_MX` | Spanish (Mexico) |
| `PtBr` | `pt_BR` | Portuguese (Brazil) |
| `DeDe` | `de_DE` | German |
| `EnGb` | `en_GB` | English (United Kingdom) |
| `EsEs` | `es_ES` | Spanish (Spain) |
| `FrFr` | `fr_FR` | French |
| `ItIt` | `it_IT` | Italian |
| `RuRu` | `ru_RU` | Russian |
| `KoKr` | `ko_KR` | Korean |
| `ZhTw` | `zh_TW` | Chinese (Traditional) |
| `ZhCn` | `zh_CN` | Chinese (Simplified) |

To convert a stored code, use `Locale::fromString('en_US')`. A code that isn't in the table throws an
`InvalidArgumentException`. The factory still accepts a code as a string, but that's deprecated and will be removed in
3.0. It doesn't check the string, and the API ignores a code it doesn't know and returns every translation.

### Regions

Every method takes a `Region`: `Region::Us`, `Region::Eu`, `Region::Kr`, `Region::Tw` or `Region::Cn`. They all
default to `Region::Us`. To convert a stored string, use `Region::from(strtolower($region))`.

### Searching

Items, item appearances, creatures, spells, mounts, encounters, azerite essences, realms, connected realms, media, and
housing decor, fixtures, fixture hooks and rooms can be searched. `search()` gets one page of results, 100 unless you ask
for another size (up to 1,000):

```php
$items = $factory->createItemService();

$page = $items->search(['name.en_US' => 'Garrosh'], orderBy: 'level:desc', page: 1, pageSize: 50);

foreach ($page['results'] as $result) {
    $item = $result['data'];
}

$pages = $page['pageCount'];
```

Blizzard returns at most 1,000 results for a search, however many pages they're on. `searchAll()` gets every result, even
past that limit, by searching again from the last ID. It always sorts by ID, and requests more only as you read them, so
you can stop early. It asks for 100 at a time. A larger `pageSize` means fewer requests, but each takes longer, so you may
need a longer [timeout](#usage):

```php
foreach ($items->searchAll(['name.en_US' => 'Sword'], pageSize: 200) as $result) {
    $item = $result['data'];
}
```

The criteria are the fields to match. A result has to match all of them:

| To find | Criteria |
|---|---|
| A value in a nested field, such as a name in one language | `['name.en_US' => 'Garrosh']` |
| Any of several values | `['level' => '60\|\|70']` |
| Anything but a value | `['level!' => 60]` |
| A range, including both ends | `['level' => '[60,70]']` |
| A range, without its ends | `['level' => '(60,70)']` |
| A minimum or a maximum | `['level' => '[60,]']` or `['level' => '[,70]']` |

`searchAll()` uses `id` itself, so it throws an `InvalidArgumentException` if that's one of the criteria. If you use a
`ResponseCache`, it keeps every page of results too, and `searchAll()` can read many large ones. For long searches, consider a factory
without one. Blizzard's
[search guide](https://community.developer.battle.net/documentation/world-of-warcraft/guides/search) has more.

### Typed responses

Some responses are also available as read-only objects, so your IDE can complete the fields and PHPStan can check them.
The method has the same name with `Typed` at the end, and takes the same parameters:

```php
$profile = $factory->createCharacterService()->forCharacterTyped('thrall', 'area-52');

$profile->level;                // 90
$profile->characterClass->name; // Shaman
$profile->guild?->name;         // null if they aren't in a guild
$profile->lastLoginAt;          // a DateTimeImmutable
$profile->raw();                // the whole response, as forCharacter() returns it
```

| Method | Returns |
|---|---|
| `Character::forCharacterTyped()` | `CharacterProfile` |
| `Item::getTyped()` | `ItemDetails` |
| `Mount::forCharacterTyped()` | `MountCollection`, with a `CollectedMount` for each mount |
| `Realm::getTyped()` | `RealmDetails` |

- The objects have the fields most apps need. Everything else is in `raw()`.
- A property is null when the API leaves the field out, such as `activeSpec` on the Anniversary realms.
- Without a [locale](#locales), names are in English. `raw()` has every translation.
- If a field the object needs is missing or has another type, the method throws a `BlizzardException` that names the
  field. The method that returns an array still works then.
- `Item::getTyped()` often throws that exception for `Locale::ItIt` on the Classic versions and WoW Forever, because
  Blizzard has no Italian name for many of their items. Use another locale there, or `get()`.

### Services

Most services name their methods the same way: `index()` lists everything, `get()` fetches one entry by its ID,
`media()` fetches an entry's images, and `forCharacter()` fetches a character's data. If a service has more than one
kind of character data, the others are named after it, such as `raidsForCharacter()`. Character names and realm slugs
can be passed in any case. Pass them unencoded (`Éowyn`, not `%C3%89owyn`): the SDK encodes them for the URL.

Older names, such as `getById()`, `allFactions()` and `getCharacters()`, still work but are deprecated, and will be
removed in 3.0. [CHANGELOG.md](CHANGELOG.md) lists what replaces each.

**Achievements**: every achievement, with its icon and category, and the ones a character has earned, with their
statistics, such as boss kills.

```php
$achievements = $factory->createAchievementService();
$all = $achievements->index();
$achievement = $achievements->get($achievementId);
$media = $achievements->media($achievementId); // the icon
$categories = $achievements->categoryIndex();
$category = $achievements->category($categoryId); // and the achievements in it
$earned = $achievements->forCharacter('thrall', 'area-52');
$statistics = $achievements->statisticsForCharacter('thrall', 'area-52');
```

**Appearance**: a character's customizations, and the look of their equipped items.

```php
$appearance = $factory->createAppearanceService()->forCharacter('thrall', 'area-52');
```

**Auctions**: everything for sale on a connected realm, and the commodities (items that stack, such as ore and potions)
that a whole region shares. Prices are in copper: 10,000 copper is 1 gold.

```php
$auctions = $factory->createAuctionService();
$forSale = $auctions->forConnectedRealm($connectedRealmId);
$commodities = $auctions->commodities(Region::Eu);
```

The connected realm service explains how to find its ID. These responses are large, commodities most of all. If they
time out, use a factory with a longer `$timeout`, and if they run out of memory, raise PHP's `memory_limit`. A
`ResponseCache` stores them too, and keeps them for `$dynamicTtl`, so for auctions consider a factory without one.

That works for `GameVersion::Classic` too. The Anniversary and Classic Era realms have separate Alliance, Horde and
Blackwater auction houses instead. Blizzard lists them, but when we checked in December 2026, asking for the auctions in
one always answered with a 404, which throws a `NotFoundException`:

```php
$auctions = $anniversary->createAuctionService(); // from a factory for ClassicAnniversary or ClassicEra
$houses = $auctions->houseIndex($connectedRealmId);
$forSale = $auctions->house($connectedRealmId, $auctionHouseId); // a 404 in December 2026
```

**Azerite essences**: the powers for the Heart of Azeroth, from Battle for Azeroth, with their icons.

```php
$essences = $factory->createAzeriteEssenceService();
$all = $essences->index();
$essence = $essences->get($essenceId); // its powers at each rank
$media = $essences->media($essenceId); // the icon
$holyPaladin = $essences->search(['allowed_specializations.id' => 65]);
```

You can [search](#searching) them, but only with `search()`. The results have no `id` for `searchAll()` to go by, only a
link with the ID in it (`key.href`). There are few enough essences to fit on one page.

**Characters**: a character's profile summary (level, class, guild, item level), and whether they're still valid.

```php
$characters = $factory->createCharacterService();
$summary = $characters->forCharacter('thrall', 'area-52');
$status = $characters->statusForCharacter('thrall', 'area-52'); // throws a NotFoundException if they're gone
```

The profile summary is also available as a [typed object](#typed-responses).

**Character media**: avatar, inset and render images.

```php
$media = $factory->createCharacterMediaService()->forCharacter('thrall', 'area-52');
```

**Collections**: an index of a character's collections, and the ones without a section of their own below.

```php
$index = $factory->createCollectionService()->forCharacter('thrall', 'area-52');
$transmogs = $factory->createTransmogService()->forCharacter('thrall', 'area-52');
```

**Connected realms**: groups of realms whose players share an auction house and Mythic+ leaderboards. A realm that isn't
grouped with others has a connected realm of its own.

```php
$connectedRealms = $factory->createConnectedRealmService();
$all = $connectedRealms->index(); // only links, with the ID in each one
$connectedRealm = $connectedRealms->get(11); // its realms and status
```

To find a realm's connected realm, take the ID from the realm service's `getTyped()`:

```php
$realm = $factory->createRealmService()->getTyped('area-52');
$connectedRealm = $connectedRealms->get($realm->connectedRealmId);
```

You can also [search](#searching) them.

**Covenants**: the covenants from Shadowlands, with their icons, and conduits. For soulbinds, use the soulbind service.

```php
$covenants = $factory->createCovenantService();
$all = $covenants->index();
$kyrian = $covenants->get(1); // its abilities, soulbinds and renown rewards
$media = $covenants->media(1); // the icon
$conduits = $covenants->conduitIndex();
$conduit = $covenants->conduit($conduitId); // its item, socket type and ranks
```

Blizzard also lists a few Dragonflight factions with renown here. They have renown rewards, but no abilities, soulbinds or
icon.

**Creatures**: creatures and their images, and every creature family and type. There's no list of creatures, but
you can [search](#searching) them.

```php
$creatures = $factory->createCreatureService();
$creature = $creatures->get($creatureId);
$image = $creatures->displayMedia($displayId); // the IDs are in the creature's creature_displays
$families = $creatures->familyIndex();
$wolf = $creatures->family(1);
$familyMedia = $creatures->familyMedia(1); // the icon
$types = $creatures->typeIndex();
$beast = $creatures->type(1);
```

**Encounters**: every dungeon and raid boss in the dungeon journal, and the ones a character has killed.

```php
$encounters = $factory->createEncounterService();
$all = $encounters->index();
$encounter = $encounters->get($encounterId); // its creatures, loot and abilities
$ragnaros = $encounters->search(['name.en_US' => 'Ragnaros']);
$dungeons = $encounters->dungeonsForCharacter('thrall', 'area-52');
$raids = $encounters->raidsForCharacter('thrall', 'area-52');
```

You can also [search](#searching) them. The results are large, so keep `pageSize` to a few hundred: a page of 1,000 can use
more than PHP's default `memory_limit`.

**Equipment**: the items a character has equipped.

```php
$equipment = $factory->createEquipmentService()->forCharacter('thrall', 'area-52');
```

**Factions**

```php
$factions = $factory->createFactionService();
$all = $factions->index();
$horde = $factions->get(67);
```

**Game regions**: the regions as the game's data lists them, with their IDs, names and tags. To choose which region a
request goes to, use the [`Region`](#regions) enum instead.

```php
$gameRegions = $factory->createGameRegionService();
$all = $gameRegions->index(); // only links, with the ID in each one
$gameRegion = $gameRegions->get(1);
```

**Guild crests**: the borders, emblems and colors a guild's crest can have, and their images.

```php
$crests = $factory->createGuildCrestService();
$parts = $crests->index();
$border = $crests->borderMedia(0); // the IDs are in index()
$emblem = $crests->emblemMedia(0);
```

**Guilds**: a guild's summary, achievements, recent activity and members. Pass the guild's name (`Example Guild`) or its
slug (`example-guild`).

```php
$guilds = $factory->createGuildService();
$guild = $guilds->get('Example Guild', 'area-52');
$achievements = $guilds->achievements('Example Guild', 'area-52');
$activity = $guilds->activity('Example Guild', 'area-52');
$roster = $guilds->roster('Example Guild', 'area-52');
```

**Hall of fame**: the first guilds in each faction to finish a raid on Mythic difficulty.

```php
$hallOfFame = $factory->createHallOfFameService()->get('castle-nathria', 'horde');
```

Not every raid has one. One that doesn't answers with a 404, which throws a `NotFoundException`.

**Heirlooms**: every heirloom, and the ones a character has.

```php
$heirlooms = $factory->createHeirloomService();
$all = $heirlooms->index();
$heirloom = $heirlooms->get($heirloomId);
$collected = $heirlooms->forCharacter('thrall', 'area-52');
```

**Housing**: decor, the parts a house is built from, neighborhoods, and a character's houses and decor.

```php
$decor = $factory->createDecorService();
$all = $decor->index();
$fireplace = $decor->get($decorId); // and its item
$collected = $decor->forCharacter('thrall', 'area-52');

$fixtures = $factory->createFixtureService()->index(); // the parts of the outside, such as doors and windows
$hooks = $factory->createFixtureHookService()->index(); // the places on a fixture where another one can go
$rooms = $factory->createRoomService()->index();

$neighborhoods = $factory->createNeighborhoodService();
$maps = $neighborhoods->mapIndex();
$map = $neighborhoods->map($mapId);
$neighborhood = $neighborhoods->get($mapId, $neighborhoodId);

$house = $factory->createHouseService()->forCharacter('thrall', 'area-52', 1); // their first house
```

The fixture, fixture hook and room services have `get()` too, and all four kinds of housing data can be
[searched](#searching). Searching fixture hooks only gives their IDs. There's no list of neighborhoods, only of their maps.

**Hunter pets**: the pets a hunter has tamed.

```php
$hunterPets = $factory->createHunterPetService()->forCharacter('thrall', 'area-52');
```

**Item appearances**: how items look, for transmogrification, by set and by slot.

```php
$appearances = $factory->createItemAppearanceService();
$appearance = $appearances->get($appearanceId); // and the items that have it
$sets = $appearances->setIndex();
$set = $appearances->set($setId);
$slots = $appearances->slotIndex(); // only links, with the slot's type in each one
$head = $appearances->slot('HEAD'); // every appearance for that slot
```

There's no list of every appearance, but you can [search](#searching) them.

**Items**: items and their icons, and every item class and set. There's no list of items, but you can
[search](#searching) them.

```php
$items = $factory->createItemService();
$thunderfury = $items->get(19019);
$media = $items->media(19019); // the icon
$classes = $items->classIndex();
$weapons = $items->class(2); // and its subclasses
$swords = $items->subclass(2, 7); // one-handed swords: a subclass ID is only unique within its class
$sets = $items->setIndex();
$set = $items->set($setId); // its items and bonuses
```

An item is also available as a [typed object](#typed-responses).

**Journal**: the dungeon journal's expansions, dungeons and raids. For the bosses, use the encounter service.

```php
$journal = $factory->createJournalService();
$expansions = $journal->expansionIndex(); // in tiers, which has one for the current season too
$expansion = $journal->expansion($expansionId); // its dungeons and raids
$instances = $journal->instanceIndex(); // every dungeon and raid
$instance = $journal->instance($instanceId); // its encounters and difficulty modes
$media = $journal->instanceMedia($instanceId); // the image
```

**Media**: a search of the images for every kind of game data, by tag. A tag is the kind of data, such as `item` or `spell`.

```php
$page = $factory->createMediaService()->search(['tags' => 'item']);
```

It only has `search()`, since different kinds of media share the same IDs, which `searchAll()` goes by. To get the images
of one thing, use `media()` on its own service instead.

**Modified crafting**: the optional reagents that change what a recipe makes, and the slots they go in.

```php
$modifiedCrafting = $factory->createModifiedCraftingService();
$links = $modifiedCrafting->index(); // links to the two lists below
$categories = $modifiedCrafting->categoryIndex();
$category = $modifiedCrafting->category($categoryId);
$slotTypes = $modifiedCrafting->reagentSlotTypeIndex(); // in slot_types
$slotType = $modifiedCrafting->reagentSlotType($slotTypeId); // and the categories that fit in it
```

**Mounts**: every mount and where it comes from, and the ones a character has.

```php
$mounts = $factory->createMountService();
$all = $mounts->index();
$mount = $mounts->get($mountId);
$collected = $mounts->forCharacter('thrall', 'area-52');
```

A character's mounts are also available as a [typed object](#typed-responses):

```php
foreach ($mounts->forCharacterTyped('thrall', 'area-52')->mounts as $mount) {
    echo $mount->name, $mount->isFavorite ? ' (favorite)' : '', PHP_EOL;
}
```

For a mount's image, pass an ID from its `creature_displays` to the creature service's `displayMedia()`.

**Mythic+**: dungeons, keystone affixes, seasons and leaderboards, and a character's profile, rating and best runs in a
season.

```php
$mythicPlus = $factory->createMythicPlusService();
$links = $mythicPlus->index(); // links to the lists below
$affixes = $mythicPlus->affixIndex();
$affix = $mythicPlus->affix($affixId);
$affixMedia = $mythicPlus->affixMedia($affixId); // the icon
$dungeons = $mythicPlus->dungeonIndex();
$dungeon = $mythicPlus->dungeon($dungeonId); // and the times to beat
$seasons = $mythicPlus->seasonIndex(); // the current one is in current_season
$season = $mythicPlus->season(13);
$periods = $mythicPlus->periodIndex(); // a period is one week, and the current one is in current_period
$period = $mythicPlus->period($periodId);
$leaderboards = $mythicPlus->leaderboardIndex($connectedRealmId); // one for each dungeon
$leaderboard = $mythicPlus->leaderboard($connectedRealmId, $dungeonId, $periodId);
$profile = $mythicPlus->forCharacter('thrall', 'area-52');
$bestRuns = $mythicPlus->seasonForCharacter('thrall', 'area-52', 13); // the IDs are in forCharacter()
```

The leaderboards are for a connected realm, not a single one. The connected realm service explains how to find its ID.

**Pets**: every battle pet and pet ability, with their icons, and the pets a character has.

```php
$pets = $factory->createPetService();
$all = $pets->index();
$pet = $pets->get($petId);
$media = $pets->media($petId); // the icon
$abilities = $pets->abilityIndex();
$ability = $pets->ability($abilityId);
$abilityMedia = $pets->abilityMedia($abilityId); // the icon
$collected = $pets->forCharacter('thrall', 'area-52');
```

**Playable classes**: every class, with its icon, specializations and PvP talent slots.

```php
$classes = $factory->createPlayableClassService();
$all = $classes->index();
$mage = $classes->get(8);
$media = $classes->media(8); // the icon
$slots = $classes->pvpTalentSlots(8);
```

**Playable races**: every race, with its faction and the classes it can be.

```php
$races = $factory->createPlayableRaceService();
$all = $races->index();
$orc = $races->get(2);
```

**Power types**: what abilities cost, such as mana, rage and energy.

```php
$powerTypes = $factory->createPowerTypeService();
$all = $powerTypes->index();
$mana = $powerTypes->get(0);
```

**Professions**: every profession, with its skill tiers and recipes, and a character's professions, with their skill and
known recipes.

```php
$professions = $factory->createProfessionService();
$all = $professions->index();
$blacksmithing = $professions->get(164);
$media = $professions->media(164); // the icon
$tier = $professions->skillTier(164, $skillTierId); // the IDs are in the profession's skill_tiers
$recipe = $professions->recipe($recipeId); // the IDs are in the skill tier's categories
$recipeMedia = $professions->recipeMedia($recipeId); // the icon
$known = $professions->forCharacter('thrall', 'area-52');
```

In retail, a skill tier is a profession's recipes from one expansion. Some professions, such as Archaeology, have none. A recipe
doesn't always say which item it makes.

**PvP**: seasons, with their leaderboards and rewards, rating tiers, and a character's honor, battleground statistics and
rating in a bracket.

```php
$pvp = $factory->createPvpService();
$seasons = $pvp->seasonIndex(); // the current one is in current_season
$season = $pvp->season($seasonId);
$leaderboards = $pvp->leaderboardIndex($seasonId); // one for each bracket
$leaderboard = $pvp->leaderboard($seasonId, '3v3');
$rewards = $pvp->rewards($seasonId);
$tiers = $pvp->tierIndex();
$tier = $pvp->tier($tierId); // and the ratings it covers
$tierMedia = $pvp->tierMedia($tierId); // the icon
$summary = $pvp->forCharacter('thrall', 'area-52');
$arena = $pvp->bracketForCharacter('thrall', 'area-52', '3v3');
```

A bracket is `2v2`, `3v3`, `rbg`, or one for a specialization, such as `shuffle-mage-frost`. The summary links to the ones
the character has played.

Classic Era has its seasons under PvP regions, which aren't the same as a `Region`:

```php
$pvp = $era->createPvpService(); // from a factory for ClassicEra
$seasons = $pvp->regionSeasonIndex($pvpRegionId); // the current one is in current_season
$season = $pvp->regionSeason($pvpRegionId, $seasonId);
$leaderboards = $pvp->regionLeaderboardIndex($pvpRegionId, $seasonId);
$leaderboard = $pvp->regionLeaderboard($pvpRegionId, $seasonId, '3v3');
```

Blizzard also documents a list of PvP regions, `regionIndex()`, and a season's rewards, `regionRewards()`. When we checked
in the US in December 2026, both answered with a 404, the PvP regions that worked were 1 and 2, and the leaderboard we
tried (3v3) had no players.

**Quests**: quests, by category, area or type, and the ones a character has in progress or has completed.

```php
$quests = $factory->createQuestService();
$links = $quests->index(); // links to the three lists below
$categories = $quests->categoryIndex(); // such as holidays and classes
$category = $quests->category($categoryId); // and its quests
$areas = $quests->areaIndex(); // zones and dungeons
$area = $quests->area($areaId); // and its quests
$types = $quests->typeIndex(); // such as group and raid
$type = $quests->type($typeId); // and its quests
$quest = $quests->get($questId);
$inProgress = $quests->forCharacter('thrall', 'area-52');
$completed = $quests->completedForCharacter('thrall', 'area-52');
```

**Realms**: every realm, and a realm's type, time zone and connected realm.

```php
$realms = $factory->createRealmService();
$all = $realms->index();
$realm = $realms->get('area-52'); // by its slug
```

A single realm is also available as a [typed object](#typed-responses), which has the ID of its connected realm.

**Reputation**: a character's standings, and the tiers that standings are measured in.

```php
$reputation = $factory->createReputationService();
$standings = $reputation->forCharacter('thrall', 'area-52');
$tiers = $reputation->tierIndex();
$tier = $reputation->tier(2);
```

**Soulbinds**: every soulbind from Shadowlands, and a character's covenant, renown and soulbinds.

```php
$soulbinds = $factory->createSoulbindService();
$all = $soulbinds->index();
$soulbind = $soulbinds->get($soulbindId); // and its covenant
$character = $soulbinds->forCharacter('thrall', 'area-52');
```

**Specializations**: every specialization, with its icon, and the specializations and talents a character has.

```php
$specializations = $factory->createSpecializationService();
$all = $specializations->index();
$frostMage = $specializations->get(64);
$media = $specializations->media(64); // the icon
$character = $specializations->forCharacter('thrall', 'area-52');
```

**Spells**: a spell's description and icon. There's no list of spells, but you can [search](#searching) them.

```php
$spells = $factory->createSpellService();
$spell = $spells->get($spellId);
$media = $spells->media($spellId); // the icon
```

**Statistics**: a character's combat statistics, such as health and critical strike.

```php
$statistics = $factory->createStatisticsService()->forCharacter('thrall', 'area-52');
```

**Talents**: every talent, PvP talent and talent tree. For the ones a character has chosen, use the specialization
service.

```php
$talents = $factory->createTalentService();
$all = $talents->index();
$talent = $talents->get($talentId);
$pvpTalents = $talents->pvpIndex();
$pvpTalent = $talents->pvp($pvpTalentId);
$trees = $talents->treeIndex();
$tree = $talents->tree($treeId); // every node, for all of the class's specializations
$frostMage = $talents->treeForSpecialization($treeId, 64);
```

The class and specialization trees in `treeIndex()` have no `id`. The IDs are in each one's link (`key.href`), such as
`.../talent-tree/{treeId}/playable-specialization/{specializationId}`.

**Tech talents**: talents outside the usual trees, such as those of class halls and covenants, with their icons.

```php
$techTalents = $factory->createTechTalentService();
$all = $techTalents->index();
$talent = $techTalents->get($talentId); // and its place in its tree
$media = $techTalents->media($talentId); // the icon
$trees = $techTalents->treeIndex(); // only IDs, no names
$tree = $techTalents->tree($treeId); // and its talents
```

**Titles**: every title and how it's earned, and the ones a character has.

```php
$titles = $factory->createTitleService();
$all = $titles->index();
$title = $titles->get($titleId);
$earned = $titles->forCharacter('thrall', 'area-52'); // and the one they use
```

**Toys**: every toy and where it comes from, and the ones a character has.

```php
$toys = $factory->createToyService();
$all = $toys->index();
$toy = $toys->get($toyId);
$collected = $toys->forCharacter('thrall', 'area-52');
```

**WoW Token**: what a token costs in a region, in copper, and when the price last changed.

```php
$token = $factory->createWowTokenService()->index(Region::Eu);
$gold = $token['price'] / 10000;
```

**Account**: a player's characters and account-wide collections. These need the player to
[sign in with Battle.net](#signing-in-with-battlenet), and take the token from that instead of using your client
credentials.

```php
$account = $factory->createAccountService();
$profile = $account->characters($token);
$character = $account->protectedCharacter($token, $realmId, $characterId); // the IDs are in characters()
$collections = $account->collections($token); // links to the ones below
$decor = $account->decor($token);
$heirlooms = $account->heirlooms($token);
$mounts = $account->mounts($token);
$pets = $account->pets($token);
$toys = $account->toys($token);
$transmogs = $account->transmogs($token);
```

### Signing in with Battle.net

First, add your redirect URL to your client in the Blizzard developer portal. It must match the one in your code
exactly.

1. Send the player to Battle.net, with a random `state` that you keep in their session:

   ```php
   $account = $factory->createAccountService();

   $_SESSION['oauth_state'] = bin2hex(random_bytes(16));
   header('Location: ' . $account->authorizeUrl('https://example.com/callback', $_SESSION['oauth_state']));
   exit;
   ```

2. When they come back, check the `state`, which proves the sign-in started on your site. Then exchange the code for
   their token. If they declined, there's an `error` in the URL instead of a `code`.

   ```php
   $state = $_SESSION['oauth_state'] ?? '';
   unset($_SESSION['oauth_state']);

   if ($state === '' || !hash_equals($state, $_GET['state'] ?? '') || !isset($_GET['code'])) {
       exit('Sign-in failed. Please try again.');
   }

   $token = $account->token($_GET['code'], 'https://example.com/callback');
   $_SESSION['blizzard_token'] = $token->toArray();
   ```

3. Use the token for as many requests as you like until it expires. A code works only once, so store the token, not
   the code:

   ```php
   use Fusani\Blizzard\OAuth\AccessToken;

   $token = AccessToken::fromArray($_SESSION['blizzard_token'] ?? null);

   if ($token === null || $token->isExpired(time())) {
       header('Location: /sign-in'); // your page that does step 1
       exit;
   }

   $mounts = $account->mounts($token);
   ```

The SDK doesn't store players' tokens. A token gives access to the player's account data, so keep it on the server and
out of logs. A token that Blizzard rejects throws an `AuthenticationException` without a retry, since only the player
can get a new one.

Both `authorizeUrl()` and `token()` ask for the `wow.profile` scope unless you say otherwise, so pass the same scope to
both. For a player outside the US, pass their region to **every** call, including the ones that use the token. The token
doesn't remember its region, and without one, `mounts($token)` asks the US API:

```php
$url = $account->authorizeUrl($redirectUri, $state, 'openid wow.profile', Region::Eu);
$token = $account->token($code, $redirectUri, 'openid wow.profile', Region::Eu);
$mounts = $account->mounts($token, Region::Eu);
```

### Error handling

Every failed request throws a `Fusani\Blizzard\Exception\BlizzardException`. Three subclasses cover the common cases:

- `NotFoundException` for a 404, such as a character that doesn't exist;
- `AuthenticationException` for a 401 that's still a 401 after the SDK gets a new token, which usually means the
  credentials are wrong, or for a player's token or authorization code that was rejected;
- `RateLimitException` for a 429, when the client has gone over Blizzard's limit of 100 requests a second or 36,000
  an hour (and is still over it after any retries). `getRetryAfter()` returns how many seconds the server asked you
  to wait, or `null` if it didn't say.

The exception code is the HTTP status, or 0 if the API couldn't be reached. When the API or OAuth server explains the
error, the message includes its explanation, e.g. `GET /profile/user/wow returned 403 Forbidden: Account is not
linked`. `getResponseBody()` returns the decoded JSON error body, such as
`['code' => 403, 'type' => 'BLZWEBAPI00000403', 'detail' => '...']`, or `null` if the server didn't respond or the
body wasn't JSON.

```php
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Exception\RateLimitException;

try {
    $pets = $factory->createPetService()->forCharacter($name, $realm);
} catch (NotFoundException) {
    $pets = null;
} catch (RateLimitException $e) {
    $tryAgainIn = $e->getRetryAfter() ?? 60; // seconds
} catch (BlizzardException $e) {
    error_log($e->getMessage());
}
```

A character name or realm slug of `.` or `..` can't be put in a URL safely, so it throws a `NotFoundException` with
code 404 without sending a request.

## Development

```bash
composer install
composer check           # Pint, PHPStan (level max) and PHPUnit, the same checks CI runs
composer test:coverage   # coverage report (needs PCOV or Xdebug)
```

`composer test:live` runs a separate suite against the real API. It's skipped unless `BLIZZARD_CLIENT_ID` and
`BLIZZARD_CLIENT_SECRET` are set. The character endpoints also need `BLIZZARD_TEST_REALM` and
`BLIZZARD_TEST_CHARACTER`, and `BLIZZARD_TEST_REGION` picks the region (`us` by default). You can set them in a
local `phpunit.xml`, which git ignores.

See [CONTRIBUTING.md](CONTRIBUTING.md) for how changes and releases work, and [CHANGELOG.md](CHANGELOG.md) for
what's changed, including how to upgrade from 1.x.

## License

[MIT](LICENSE)
