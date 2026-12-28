<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(CharacterProfile::class)]
#[CoversClass(CharacterTitle::class)]
#[CoversClass(GuildReference::class)]
#[CoversClass(NamedReference::class)]
#[CoversClass(NamedType::class)]
#[CoversClass(RealmReference::class)]
#[CoversClass(ResponseReader::class)]
class CharacterProfileTest extends TestCase
{
    /**
     * Checks that every property is read from a real retail response.
     *
     * @return void
     */
    public function testReadsRetailProfile(): void
    {
        $profile = new CharacterProfile($this->fixture('character-profile'));

        $this->assertSame(1000001, $profile->id);
        $this->assertSame('Thrall', $profile->name);
        $this->assertSame(90, $profile->level);
        $this->assertSame('FEMALE', $profile->gender->type);
        $this->assertSame('Female', $profile->gender->name);
        $this->assertSame('HORDE', $profile->faction->type);
        $this->assertSame(31, $profile->race->id);
        $this->assertSame('Zandalari Troll', $profile->race->name);
        $this->assertSame(11, $profile->characterClass->id);
        $this->assertSame('Druid', $profile->characterClass->name);
        $this->assertSame(102, $profile->activeSpec?->id);
        $this->assertSame('Balance', $profile->activeSpec->name);
        $this->assertSame(3676, $profile->realm?->id);
        $this->assertSame('Area 52', $profile->realm->name);
        $this->assertSame('area-52', $profile->realm->slug);
        $this->assertSame(2000002, $profile->guild?->id);
        $this->assertSame('Test Guild', $profile->guild->name);
        $this->assertSame('area-52', $profile->guild->realm?->slug);
        $this->assertSame('HORDE', $profile->guild->faction->type);
        $this->assertSame(801, $profile->activeTitle?->id);
        $this->assertSame("Fabled Vanquisher of The First Hash'ey", $profile->activeTitle->name);
        $this->assertSame("{name}, Fabled Vanquisher of The First Hash'ey", $profile->activeTitle->displayString);
        $this->assertSame(25000, $profile->achievementPoints);
        $this->assertSame(334, $profile->averageItemLevel);
        $this->assertSame(334, $profile->equippedItemLevel);
        $this->assertSame('2025-12-28T12:00:00+00:00', $profile->lastLoginAt?->format(DATE_ATOM));
    }

    /**
     * Checks that fields the Anniversary realms leave out are null, in a real response.
     *
     * @return void
     */
    public function testReadsClassicAnniversaryProfile(): void
    {
        $profile = new CharacterProfile($this->fixture('character-profile-classic-anniversary'));

        $this->assertSame(70, $profile->level);
        $this->assertSame('Paladin', $profile->characterClass->name);
        $this->assertSame(144, $profile->averageItemLevel);
        $this->assertSame(142, $profile->equippedItemLevel);
        $this->assertNull($profile->activeSpec);
        $this->assertNull($profile->achievementPoints);
        $this->assertSame('Infernal Gladiator %s', $profile->activeTitle?->name);
        $this->assertNull($profile->activeTitle->id);
        $this->assertNull($profile->activeTitle->displayString);
    }

    /**
     * Checks that names are in English when a real response has every translation, and raw() keeps them all.
     *
     * @return void
     */
    public function testReadsEnglishFromEveryLocale(): void
    {
        $response = $this->fixture('character-profile-every-locale');
        $profile = new CharacterProfile($response);

        $this->assertSame('Zandalari Troll', $profile->race->name);
        $this->assertSame('Area 52', $profile->realm?->name);
        $this->assertSame('Test Guild', $profile->guild?->name);
        $this->assertSame($response, $profile->raw());
    }

    /**
     * Checks that a profile with only the required fields has null for all the others.
     *
     * @return void
     */
    public function testOptionalFieldsAreNull(): void
    {
        $required = ['id', 'name', 'level', 'gender', 'faction', 'race', 'character_class'];
        $profile = new CharacterProfile(
            array_intersect_key($this->fixture('character-profile'), array_flip($required))
        );

        $this->assertNull($profile->activeSpec);
        $this->assertNull($profile->realm);
        $this->assertNull($profile->guild);
        $this->assertNull($profile->activeTitle);
        $this->assertNull($profile->achievementPoints);
        $this->assertNull($profile->averageItemLevel);
        $this->assertNull($profile->equippedItemLevel);
        $this->assertNull($profile->lastLoginAt);
    }

    /**
     * Checks that a guild without a realm can be read, since WoW Forever has no realms.
     *
     * @return void
     */
    public function testGuildWithoutRealm(): void
    {
        $guild = ['id' => 1, 'name' => 'Test Guild', 'faction' => ['type' => 'HORDE', 'name' => 'Horde']];
        $response = array_replace($this->fixture('character-profile'), ['realm' => null, 'guild' => $guild]);
        $profile = new CharacterProfile($response);

        $this->assertNull($profile->realm);
        $this->assertSame('Test Guild', $profile->guild?->name);
        $this->assertNull($profile->guild->realm);
    }

    /**
     * Checks that a field that isn't as expected throws an exception that names it.
     *
     * @param array<string, mixed> $changes the fields to change in a real response
     * @param string $field the field the exception should name
     * @return void
     */
    #[DataProvider('unexpectedFields')]
    public function testUnexpectedFieldThrows(array $changes, string $field): void
    {
        $this->expectException(BlizzardException::class);
        $this->expectExceptionMessage("\"$field\"");

        new CharacterProfile(array_replace($this->fixture('character-profile'), $changes));
    }

    /**
     * Get responses with a field that's missing or has the wrong type.
     *
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function unexpectedFields(): array
    {
        return [
            'missing number' => [['id' => null], 'id'],
            'number as a string' => [['level' => '90'], 'level'],
            'optional number as a string' => [['achievement_points' => '1'], 'achievement_points'],
            'missing string' => [['name' => null], 'name'],
            'string as a number' => [['name' => 5], 'name'],
            'translations without English' => [['name' => ['de_DE' => 'Thrall']], 'name'],
            'missing object' => [['race' => null], 'race'],
            'object as a string' => [['race' => 'Orc'], 'race'],
            'missing field in an object' => [['race' => ['id' => 2]], 'race.name'],
            'missing field in a nested object' => [
                ['guild' => ['id' => 1, 'name' => 'Test Guild', 'realm' => ['id' => 1, 'name' => 'Area 52']]],
                'guild.realm.slug',
            ],
        ];
    }

    /**
     * Load a saved api response.
     *
     * @param string $name the file's name in tests/fixtures, without its extension
     * @return array<mixed>
     */
    private function fixture(string $name): array
    {
        $json = file_get_contents(dirname(__DIR__, 3) . "/fixtures/$name.json");
        $this->assertIsString($json);
        $response = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        $this->assertIsArray($response);

        return $response;
    }
}
