<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * The subclass of an item's class, such as swords for weapons.
 */
final class ItemSubclass
{
    /** @var int its ID, unique only within its item class */
    public readonly int $id;

    /** @var string|null its name, or null if it has none, as for the WoW Token in the Classic versions */
    public readonly ?string $name;

    /**
     * Build it from its object in a response.
     *
     * @internal typed responses build these themselves
     * @param ResponseReader $reader reads the object
     * @throws BlizzardException if the ID is missing, or a field has an unexpected type
     */
    public function __construct(ResponseReader $reader)
    {
        $this->id = $reader->int('id');
        $this->name = $reader->optionalString('name');
    }
}
