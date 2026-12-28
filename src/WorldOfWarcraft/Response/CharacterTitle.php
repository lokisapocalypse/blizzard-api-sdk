<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * The title a character shows with their name.
 */
final class CharacterTitle
{
    /** @var int|null its ID, which Classic leaves out */
    public readonly ?int $id;

    /** @var string the title, e.g. `the Patient`. In Classic, `%s` marks where the character's name goes */
    public readonly string $name;

    /** @var string|null the title with `{name}` where the character's name goes, which Classic leaves out */
    public readonly ?string $displayString;

    /**
     * Build it from its object in a response.
     *
     * @internal typed responses build these themselves
     * @param ResponseReader $reader reads the object
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(ResponseReader $reader)
    {
        $this->id = $reader->optionalInt('id');
        $this->name = $reader->string('name');
        $this->displayString = $reader->optionalString('display_string');
    }
}
