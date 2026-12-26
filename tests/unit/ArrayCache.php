<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use DateInterval;
use LogicException;
use Psr\SimpleCache\CacheInterface;

/**
 * A PSR-16 cache in memory, with a clock the tests can move forward to make entries expire.
 */
class ArrayCache implements CacheInterface
{
    /** @var array<string, array{mixed, int}> each entry's value, and the second it expires */
    private array $entries = [];

    /** @var int the current second */
    private int $now = 0;

    /**
     * Move the clock forward.
     *
     * @param int $seconds how far to move it
     * @return void
     */
    public function advance(int $seconds): void
    {
        $this->now += $seconds;
    }

    /**
     * List the keys of every entry, expired or not.
     *
     * @phpstan-impure
     * @return list<string>
     */
    public function keys(): array
    {
        return array_keys($this->entries);
    }

    /**
     * Get an entry's value, or the default if it's missing or expired.
     *
     * @param string $key the entry's key
     * @param mixed $default what to return without an entry
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->has($key) ? $this->entries[$key][0] : $default;
    }

    /**
     * Save an entry.
     *
     * @param string $key the entry's key
     * @param mixed $value the value to save
     * @param int|DateInterval|null $ttl seconds until it expires
     * @return bool
     * @throws LogicException if the ttl isn't in seconds, which the SDK always uses
     */
    public function set(string $key, mixed $value, int|DateInterval|null $ttl = null): bool
    {
        if (!is_int($ttl)) {
            throw new LogicException('Expected a ttl in seconds.');
        }

        $this->entries[$key] = [$value, $this->now + $ttl];

        return true;
    }

    /**
     * Delete an entry.
     *
     * @param string $key the entry's key
     * @return bool
     */
    public function delete(string $key): bool
    {
        unset($this->entries[$key]);

        return true;
    }

    /**
     * Delete every entry.
     *
     * @return bool
     */
    public function clear(): bool
    {
        $this->entries = [];

        return true;
    }

    /**
     * Say whether there's an entry that hasn't expired.
     *
     * @param string $key the entry's key
     * @return bool
     */
    public function has(string $key): bool
    {
        return isset($this->entries[$key]) && $this->entries[$key][1] > $this->now;
    }

    /**
     * Not used by the SDK.
     *
     * @param iterable<string> $keys the entries' keys
     * @param mixed $default what to return for a missing entry
     * @return iterable<string, mixed>
     * @throws LogicException always
     */
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        throw new LogicException('Not implemented.');
    }

    /**
     * Not used by the SDK.
     *
     * @param iterable<mixed> $values the values to save, by key
     * @param int|DateInterval|null $ttl seconds until they expire
     * @return bool
     * @throws LogicException always
     */
    public function setMultiple(iterable $values, int|DateInterval|null $ttl = null): bool
    {
        throw new LogicException('Not implemented.');
    }

    /**
     * Not used by the SDK.
     *
     * @param iterable<string> $keys the entries' keys
     * @return bool
     * @throws LogicException always
     */
    public function deleteMultiple(iterable $keys): bool
    {
        throw new LogicException('Not implemented.');
    }
}
