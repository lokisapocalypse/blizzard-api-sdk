<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * A link to another entry in the game data, such as a race or a class, with its ID and name.
 */
final class NamedReference
{
    /** @var int its ID */
    public readonly int $id;

    /** @var string its name */
    public readonly string $name;

    /**
     * Build it from its object in a response.
     *
     * @internal typed responses build these themselves
     * @param ResponseReader $reader reads the object
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(ResponseReader $reader)
    {
        $this->id = $reader->int('id');
        $this->name = $reader->string('name');
    }
}
