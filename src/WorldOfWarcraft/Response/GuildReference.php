<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * The guild that a character is in.
 */
final class GuildReference
{
    /** @var int its ID */
    public readonly int $id;

    /** @var string its name */
    public readonly string $name;

    /** @var RealmReference|null the guild's realm, which can differ from the character's, or null if there's none, as in
     *     WoW Forever */
    public readonly ?RealmReference $realm;

    /** @var NamedType the guild's faction */
    public readonly NamedType $faction;

    /**
     * Build it from its object in a response.
     *
     * @internal typed responses build these themselves
     * @param ResponseReader $reader reads the object
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(ResponseReader $reader)
    {
        $realm = $reader->optionalObject('realm');

        $this->id = $reader->int('id');
        $this->name = $reader->string('name');
        $this->realm = $realm === null ? null : new RealmReference($realm);
        $this->faction = new NamedType($reader->object('faction'));
    }
}
