<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use Exception;
use InvalidArgumentException;
use Psr\SimpleCache\CacheInterface;

/**
 * Keeps game data responses in a PSR-16 cache, so the same data isn't requested again until it expires.
 *
 * Only the static and dynamic namespaces are cached. Profile responses never are, since they're about a player. A cache
 * that fails is treated as empty, so it costs a request to the api but doesn't break anything.
 */
class ResponseCache
{
    /** @var int seconds to keep data that changes only with patches: a day */
    public const DEFAULT_STATIC_TTL = 86400;

    /** @var int seconds to keep data that changes between patches: an hour */
    public const DEFAULT_DYNAMIC_TTL = 3600;

    /** @var CacheInterface where the responses are kept */
    private CacheInterface $cache;

    /** @var int seconds to keep responses from static namespaces, or 0 to not cache them */
    private int $staticTtl;

    /** @var int seconds to keep responses from dynamic namespaces, or 0 to not cache them */
    private int $dynamicTtl;

    /**
     * Set where responses are kept, and for how long.
     *
     * @param CacheInterface $cache where the responses are kept
     * @param int $staticTtl seconds to keep data that changes only with patches, e.g. items, or 0 to not cache it
     * @param int $dynamicTtl seconds to keep data that changes between patches, e.g. realms, or 0 to not cache it
     * @throws InvalidArgumentException if either number of seconds is negative
     */
    public function __construct(
        CacheInterface $cache,
        int $staticTtl = self::DEFAULT_STATIC_TTL,
        int $dynamicTtl = self::DEFAULT_DYNAMIC_TTL
    ) {
        if ($staticTtl < 0 || $dynamicTtl < 0) {
            throw new InvalidArgumentException('The seconds to cache responses for must be 0 or more.');
        }

        $this->cache = $cache;
        $this->staticTtl = $staticTtl;
        $this->dynamicTtl = $dynamicTtl;
    }

    /**
     * Get the cached response to a request.
     *
     * @param Region $region the region whose api the request goes to
     * @param string $path the request's path
     * @param array<string, string> $params the request's query parameters, including its namespace and locale
     * @return array<mixed>|null the decoded response, or null if it isn't cached
     */
    public function get(Region $region, string $path, array $params): ?array
    {
        if ($this->ttl($params) === 0) {
            return null;
        }

        try {
            $response = $this->cache->get($this->key($region, $path, $params));
        } catch (Exception) {
            return null;
        }

        return is_array($response) ? $response : null;
    }

    /**
     * Save the response to a request, if it's game data.
     *
     * @param Region $region the region whose api the request went to
     * @param string $path the request's path
     * @param array<string, string> $params the request's query parameters, including its namespace and locale
     * @param array<mixed> $response the decoded response
     * @return void
     */
    public function set(Region $region, string $path, array $params, array $response): void
    {
        $ttl = $this->ttl($params);

        if ($ttl === 0) {
            return;
        }

        try {
            $this->cache->set($this->key($region, $path, $params), $response, $ttl);
        } catch (Exception) {
            // A cache that can't store the response only costs another request next time.
        }
    }

    /**
     * Get how long to keep the response to a request, from its namespace.
     *
     * @param array<string, string> $params the request's query parameters
     * @return int seconds, or 0 to not cache it
     */
    private function ttl(array $params): int
    {
        $namespace = $params['namespace'] ?? '';

        return match (true) {
            str_starts_with($namespace, 'static-') => $this->staticTtl,
            str_starts_with($namespace, 'dynamic-') => $this->dynamicTtl,
            default => 0,
        };
    }

    /**
     * Get the cache key for a request, with only the characters and length (64) every PSR-16 cache accepts.
     *
     * @param Region $region the region whose api the request goes to
     * @param string $path the request's path
     * @param array<string, string> $params the request's query parameters, in any order
     * @return string
     */
    private function key(Region $region, string $path, array $params): string
    {
        ksort($params);

        $request = implode("\n", [$region->value, $path, http_build_query($params)]);

        return 'fusani_blizzard.response.' . substr(hash('sha256', $request), 0, 32);
    }
}
