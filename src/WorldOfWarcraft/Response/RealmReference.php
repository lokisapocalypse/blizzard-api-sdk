<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * The realm that something is on.
 */
final class RealmReference
{
    /** @var int its ID */
    public readonly int $id;

    /** @var string its name */
    public readonly string $name;

    /** @var string what the services take as the realm, e.g. `area-52` */
    public readonly string $slug;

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
        $this->slug = $reader->string('slug');
    }
}
