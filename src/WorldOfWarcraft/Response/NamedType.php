<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * One of a fixed set of values, such as a faction or a gender: a code that never changes, and its name.
 */
final class NamedType
{
    /** @var string the code, the same in every locale, e.g. `HORDE` */
    public readonly string $type;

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
        $this->type = $reader->string('type');
        $this->name = $reader->string('name');
    }
}
