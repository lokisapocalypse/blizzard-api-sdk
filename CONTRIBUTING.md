# Contributing

## Development

```bash
composer install
composer check        # Pint, PHPStan (level max) and PHPUnit, the same checks CI runs
composer test:live    # optional: calls the real API (see the README for the environment variables)
```

Branch from `development` and open pull requests against it. CI must pass before a PR can merge. Add a line to the
`Unreleased` section of [CHANGELOG.md](CHANGELOG.md) for anything a user of the package would notice.

CI also runs the unit tests with the lowest dependency versions `composer.json` allows. If only that job fails, the
code uses something a newer version added: raise that package's minimum in `composer.json`, or do without it.

## Live API tests

[The live tests workflow](.github/workflows/live-tests.yml) runs `composer test:live` every Thursday, to catch
endpoints Blizzard has changed or removed. You can also start it from the
[Actions tab](https://github.com/lokisapocalypse/blizzard-api-sdk/actions/workflows/live-tests.yml). When it fails on
`development`, it opens an issue that lists the failed tests, or comments on that issue if it's still open.

It needs these repository secrets, and fails if one is missing:

| Secret | Value |
|---|---|
| `BLIZZARD_CLIENT_ID` | The client ID of an API client from the [Blizzard developer portal](https://community.developer.battle.net/access/clients) |
| `BLIZZARD_CLIENT_SECRET` | That client's secret |
| `BLIZZARD_TEST_REALM` | The slug of a US realm, e.g. `area-52` |
| `BLIZZARD_TEST_CHARACTER` | The lowercased name of a character on that realm |

Set each one with `gh secret set <name>`, which asks for the value. A few tests skip themselves if the character
lacks what they check, such as a guild, so pick one that's active. The run's log lists what was skipped.

GitHub turns off scheduled workflows after 60 days without activity in the repository. If that happens, turn it back
on in the Actions tab.

## Naming service methods

Every service in `src/WorldOfWarcraft/` names its methods the same way:

| Endpoint | Method |
|---|---|
| Game data: list | `index()` |
| Game data: one entry | `get(int $id)`, or `get(string $realm)` for a realm, which the API finds by its slug |
| Game data: an entry's images | `media(int $id)` |
| Game data: images of several kinds of entry in the same service | `<resource>Media(int $id)`, e.g. `GuildCrest::borderMedia()` |
| Game data: another resource in the same service | `<resource>Index()` and `<resource>(int $id)`, e.g. `tierIndex()` and `tier()` |
| Game data: an entry whose ID is only unique within another one | `<resource>(int $parentId, int $id)`, e.g. `Item::subclass()`. If it takes more than that to find one, each parameter is named after what it is, e.g. `MythicPlus::leaderboard()`. If it's the service's main resource, it's `get(int $parentId, int $id)`, e.g. `Neighborhood::get()` |
| Game data: search | `search()` for one page and `searchAll()` for every result, with the same parameters as `Item`'s. Leave out `searchAll()` if the results have no `id`, which it goes by, e.g. `AzeriteEssence`, or if IDs repeat, e.g. `Media` |
| Game data: a list within another entry | `<resource>Index(int $parentId)`, e.g. `Pvp::leaderboardIndex()` |
| Game data: everything in the service that belongs to another entry | `for<Other>(int $otherId)`, e.g. `Auction::forConnectedRealm()` |
| Game data: more of one entry's data | Named after the data, with the entry's ID, e.g. `PlayableClass::pvpTalentSlots()` |
| Game data: an entry as it is for another one | `<resource>For<Other>(int $id, int $otherId)`, e.g. `Talent::treeForSpecialization()` |
| Profile: a character's data | `forCharacter(string $character, string $realm)` |
| Profile: more of a character's data in the same service | `<resource>ForCharacter()`, with the same parameters, e.g. `Encounter::raidsForCharacter()`. Anything else it needs comes before the region, e.g. `Pvp::bracketForCharacter()` |
| Profile: a guild | `Guild::get(string $guild, string $realm)`. More of its data is named after the data, with the same parameters, e.g. `Guild::roster()` |
| Profile: a signed-in player's data | Named after the data, with `AccessToken $token` first, e.g. `Account::mounts()` |

- A method that returns a typed object is named after the one that returns the array, with `Typed` at the end, and takes
  the same parameters, e.g. `forCharacterTyped()`.
- `Region $region = Region::Us` is always the last parameter.
- Don't repeat the service's name in the method: `Faction::get()`, not `Faction::getFaction()`.
- To rename a public method, keep the old name until the next major version. It should only call the new one, with a
  `@deprecated` PHPDoc tag. Call it with `self::`, not `$this->`, so a subclass that already has a method with the new
  name can't cause an endless loop. Don't use PHP's `#[\Deprecated]` attribute, which writes notices to users' logs.

## Releasing

### Versioning

Releases follow [Semantic Versioning](https://semver.org/): `MAJOR.MINOR.PATCH`.

**Major** for any change that can break code that uses the package:

- raising the minimum PHP version, or requiring a new PHP extension;
- removing or renaming a public class, method, constant or enum case;
- changing a public method's parameters (adding a required one, changing a type, reordering them);
- changing a return type, or the exceptions a method throws;
- changing a default that changes behavior, such as a method's default region.

**Minor** for new features that don't break anything:

- new services, methods or enum cases;
- new optional parameters at the end of a method;
- supporting a new PHP version.

**Patch** for everything else: bug fixes, documentation, internal refactoring and dev-only dependencies.

The SDK returns the API's responses as arrays, so a change Blizzard makes to a response's shape isn't a change to the
package's version.

### Typed responses

Only the most-used responses have a typed object, in `src/WorldOfWarcraft/Response/`: there are too many endpoints to
type them all. The README lists them. For each one:

- Make a property nullable unless the API sends the field for every character or entry, in every game version.
- Keep the whole response available through `raw()`.
- Test it with real responses, saved in `tests/fixtures/`. Replace the names, IDs and realms of real characters and
  guilds first, including the ones in links.

### Tags

- Tags are the bare version with no `v` prefix (`2.0.0`, not `v2.0.0`), the same as every earlier tag.
- Tags are annotated (`git tag -a`). The release workflow refuses lightweight tags.
- Tags are made on `development`. There's no separate release branch.
- Pre-releases add `-RC1`, `-RC2` and so on (`2.0.0-RC1`). Use one before a major version, or to test a change to
  the release workflow. Composer only installs them for someone who asks for `RC` stability.

The 34 tags from `0.0.1` to `1.0.0` were made before these rules. They're lightweight, have no GitHub Releases, and
aren't numbered consistently (`0.2` has two parts, and `0.3.5` and `0.3.12` were tagged before `0.3.3` and
`0.3.10`). They stay as they are, because people may have pinned to them.

### Release notes

[CHANGELOG.md](CHANGELOG.md) follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Pushing a tag runs
[the release workflow](.github/workflows/release.yml), which creates the GitHub Release with the tag's section of the
changelog as its notes:

- a release (`2.0.0`) uses the `## [2.0.0]` section, and fails if there isn't one;
- a pre-release (`2.0.0-RC1`) uses the `## [Unreleased]` section, and is marked as a pre-release on GitHub.

Don't hard-wrap lines in the changelog: write each paragraph and list item on one line. GitHub Releases show every
newline as a line break, so a wrapped line breaks mid-sentence in the release notes.

Packagist picks up new tags through its GitHub webhook.

### Steps

1. Check that everything for the release is merged into `development` and CI passes there.
2. Pick the version from the rules above.
3. Open a PR against `development` that renames `## [Unreleased]` in the changelog to `## [X.Y.Z] - YYYY-MM-DD`,
   adds an empty `## [Unreleased]` above it, and updates the compare links at the bottom. Merge it.
4. Tag the merged commit and push the tag:

   ```bash
   git checkout development
   git pull
   git tag -a X.Y.Z -m X.Y.Z
   git push origin X.Y.Z
   ```

5. Check that [the release workflow](https://github.com/lokisapocalypse/blizzard-api-sdk/actions/workflows/release.yml) passed, that the
   [GitHub Release](https://github.com/lokisapocalypse/blizzard-api-sdk/releases) has the right notes, and that
   [Packagist](https://packagist.org/packages/fusani/blizzard) lists the version.

For a pre-release, skip step 3 and tag `X.Y.Z-RCn` instead.
