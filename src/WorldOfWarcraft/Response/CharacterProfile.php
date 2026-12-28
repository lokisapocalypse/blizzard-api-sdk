<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use DateTimeImmutable;
use Fusani\Blizzard\Exception\BlizzardException;

/**
 * A character's profile summary.
 *
 * It has the fields most apps need. raw() has everything the api sent, including any field added since.
 */
final class CharacterProfile
{
    /** @var int the character's ID, unique only together with their realm */
    public readonly int $id;

    /** @var string the character's name */
    public readonly string $name;

    /** @var int the character's level */
    public readonly int $level;

    /** @var NamedType the character's gender, `MALE` or `FEMALE` */
    public readonly NamedType $gender;

    /** @var NamedType the character's faction, e.g. `ALLIANCE` or `HORDE` */
    public readonly NamedType $faction;

    /** @var NamedReference the character's race */
    public readonly NamedReference $race;

    /** @var NamedReference the character's class */
    public readonly NamedReference $characterClass;

    /** @var NamedReference|null the specialization in use, or null if there's none, as on the Anniversary realms */
    public readonly ?NamedReference $activeSpec;

    /** @var RealmReference|null the character's realm, or null if there's none, as in WoW Forever */
    public readonly ?RealmReference $realm;

    /** @var GuildReference|null the character's guild, or null if they aren't in one */
    public readonly ?GuildReference $guild;

    /** @var CharacterTitle|null the title the character shows, or null if they don't show one */
    public readonly ?CharacterTitle $activeTitle;

    /** @var int|null the character's achievement points, or null if the game version has none */
    public readonly ?int $achievementPoints;

    /** @var int|null the average item level of the best items the character has, or null if the api leaves it out */
    public readonly ?int $averageItemLevel;

    /** @var int|null the average item level of the items the character wears, or null if the api leaves it out */
    public readonly ?int $equippedItemLevel;

    /** @var DateTimeImmutable|null when the character last logged in, in UTC, or null if the api leaves it out */
    public readonly ?DateTimeImmutable $lastLoginAt;

    /** @var array<mixed> the decoded response */
    private readonly array $response;

    /**
     * Build a profile from the api's response.
     *
     * @param array<mixed> $response the decoded response, as `Character::forCharacter()` returns it
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(array $response)
    {
        $reader = new ResponseReader($response);
        $activeSpec = $reader->optionalObject('active_spec');
        $realm = $reader->optionalObject('realm');
        $guild = $reader->optionalObject('guild');
        $activeTitle = $reader->optionalObject('active_title');
        $lastLogin = $reader->optionalInt('last_login_timestamp');

        $this->id = $reader->int('id');
        $this->name = $reader->string('name');
        $this->level = $reader->int('level');
        $this->gender = new NamedType($reader->object('gender'));
        $this->faction = new NamedType($reader->object('faction'));
        $this->race = new NamedReference($reader->object('race'));
        $this->characterClass = new NamedReference($reader->object('character_class'));
        $this->activeSpec = $activeSpec === null ? null : new NamedReference($activeSpec);
        $this->realm = $realm === null ? null : new RealmReference($realm);
        $this->guild = $guild === null ? null : new GuildReference($guild);
        $this->activeTitle = $activeTitle === null ? null : new CharacterTitle($activeTitle);
        $this->achievementPoints = $reader->optionalInt('achievement_points');
        $this->averageItemLevel = $reader->optionalInt('average_item_level');
        $this->equippedItemLevel = $reader->optionalInt('equipped_item_level');
        // The api sends milliseconds.
        $this->lastLoginAt = $lastLogin === null
            ? null
            : DateTimeImmutable::createFromTimestamp(intdiv($lastLogin, 1000));
        $this->response = $response;
    }

    /**
     * Get everything the api sent, including the fields without a property of their own.
     *
     * @return array<mixed> the decoded response, the same as `Character::forCharacter()` returns
     */
    public function raw(): array
    {
        return $this->response;
    }
}
