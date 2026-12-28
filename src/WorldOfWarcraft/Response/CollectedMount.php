<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * A mount that a character has.
 */
final class CollectedMount
{
    /** @var int the mount's ID, which `Mount::get()` takes */
    public readonly int $id;

    /** @var string the mount's name */
    public readonly string $name;

    /** @var bool whether this character can use it */
    public readonly bool $isUsable;

    /** @var bool whether it's one of their favorites */
    public readonly bool $isFavorite;

    /**
     * Build it from its object in a response.
     *
     * @internal typed responses build these themselves
     * @param ResponseReader $reader reads the object
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(ResponseReader $reader)
    {
        $mount = new NamedReference($reader->object('mount'));

        $this->id = $mount->id;
        $this->name = $mount->name;
        $this->isUsable = $reader->bool('is_useable');
        // The api only sends this for favorites.
        $this->isFavorite = $reader->optionalBool('is_favorite') ?? false;
    }
}
