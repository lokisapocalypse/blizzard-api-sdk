<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * The mounts that a character has.
 */
final class MountCollection
{
    /** @var list<CollectedMount> the mounts, in the api's order, or an empty list if there are none */
    public readonly array $mounts;

    /** @var array<mixed> the decoded response */
    private readonly array $response;

    /**
     * Build a collection from the api's response.
     *
     * @param array<mixed> $response the decoded response, as `Mount::forCharacter()` returns it
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(array $response)
    {
        // We haven't seen a response for a character without mounts, and the api leaves out some empty fields.
        $this->mounts = array_map(
            static fn (ResponseReader $mount): CollectedMount => new CollectedMount($mount),
            new ResponseReader($response)->optionalObjects('mounts') ?? []
        );
        $this->response = $response;
    }

    /**
     * Get everything the api sent, including the fields without a property of their own.
     *
     * @return array<mixed> the decoded response, the same as `Mount::forCharacter()` returns
     */
    public function raw(): array
    {
        return $this->response;
    }
}
