<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Locale;

/**
 * Reads typed values out of a decoded response, and says which field is wrong when one isn't as expected.
 *
 * @internal for the typed responses only, so it can change in any release
 */
final class ResponseReader
{
    /** @var array<mixed> the decoded object the values are read from */
    private readonly array $data;

    /** @var string where the object is in the response, e.g. `guild.`, or an empty string for the whole response */
    private readonly string $path;

    /**
     * Build a reader for a response, or for an object in one.
     *
     * @param array<mixed> $data the decoded object
     * @param string $path where the object is in the response, with a trailing dot, or an empty string for all of it
     */
    public function __construct(array $data, string $path = '')
    {
        $this->data = $data;
        $this->path = $path;
    }

    /**
     * Get a whole number.
     *
     * @param string $key the field's name
     * @return int
     * @throws BlizzardException if the field is missing or isn't a whole number
     */
    public function int(string $key): int
    {
        return $this->optionalInt($key) ?? throw $this->unexpected($key);
    }

    /**
     * Get a whole number that the response may leave out.
     *
     * @param string $key the field's name
     * @return int|null
     * @throws BlizzardException if the field isn't a whole number
     */
    public function optionalInt(string $key): ?int
    {
        $value = $this->data[$key] ?? null;

        return $value === null || is_int($value) ? $value : throw $this->unexpected($key);
    }

    /**
     * Get a string, in English if the response has every translation of it.
     *
     * @param string $key the field's name
     * @return string
     * @throws BlizzardException if the field is missing, or isn't a string or a list of translations with English
     */
    public function string(string $key): string
    {
        return $this->optionalString($key) ?? throw $this->unexpected($key);
    }

    /**
     * Get a string that the response may leave out, in English if the response has every translation of it.
     *
     * @param string $key the field's name
     * @return string|null
     * @throws BlizzardException if the field isn't a string or a list of translations with English
     */
    public function optionalString(string $key): ?string
    {
        $value = $this->data[$key] ?? null;

        if ($value === null) {
            return null;
        }

        if (is_array($value)) {
            $value = $value[Locale::EnUs->value] ?? null;
        }

        return is_string($value) ? $value : throw $this->unexpected($key);
    }

    /**
     * Get a true or false value.
     *
     * @param string $key the field's name
     * @return bool
     * @throws BlizzardException if the field is missing or isn't true or false
     */
    public function bool(string $key): bool
    {
        return $this->optionalBool($key) ?? throw $this->unexpected($key);
    }

    /**
     * Get a true or false value that the response may leave out.
     *
     * @param string $key the field's name
     * @return bool|null
     * @throws BlizzardException if the field isn't true or false
     */
    public function optionalBool(string $key): ?bool
    {
        $value = $this->data[$key] ?? null;

        return $value === null || is_bool($value) ? $value : throw $this->unexpected($key);
    }

    /**
     * Get the ID in this object's link, for an object that has only a link.
     *
     * @param string $resource what comes before the ID in the link, e.g. `connected-realm`
     * @return int
     * @throws BlizzardException if the link is missing or has no such ID
     */
    public function idInLink(string $resource): int
    {
        $pattern = '~/' . preg_quote($resource, '~') . '/(\d+)(?=[/?]|$)~';

        return preg_match($pattern, $this->string('href'), $matches) === 1
            ? (int) $matches[1]
            : throw $this->unexpected('href');
    }

    /**
     * Get a reader for each object in a list that the response may leave out.
     *
     * @param string $key the field's name
     * @return list<self>|null
     * @throws BlizzardException if the field isn't a list of objects
     */
    public function optionalObjects(string $key): ?array
    {
        $value = $this->data[$key] ?? null;

        if ($value === null) {
            return null;
        }

        if (!is_array($value) || !array_is_list($value)) {
            throw $this->unexpected($key);
        }

        $list = new self($value, "$this->path$key.");

        return array_map(static fn (int $index): self => $list->object((string) $index), array_keys($value));
    }

    /**
     * Get a reader for an object in this one.
     *
     * @param string $key the field's name
     * @return self
     * @throws BlizzardException if the field is missing or isn't an object
     */
    public function object(string $key): self
    {
        return $this->optionalObject($key) ?? throw $this->unexpected($key);
    }

    /**
     * Get a reader for an object that the response may leave out.
     *
     * @param string $key the field's name
     * @return self|null
     * @throws BlizzardException if the field isn't an object
     */
    public function optionalObject(string $key): ?self
    {
        $value = $this->data[$key] ?? null;

        if ($value === null) {
            return null;
        }

        return is_array($value) ? new self($value, "$this->path$key.") : throw $this->unexpected($key);
    }

    /**
     * Build the exception for a field that's missing or has the wrong type.
     *
     * @param string $key the field's name
     * @return BlizzardException
     */
    private function unexpected(string $key): BlizzardException
    {
        return new BlizzardException(
            sprintf('The response\'s "%s%s" is missing or isn\'t the expected type.', $this->path, $key)
        );
    }
}
