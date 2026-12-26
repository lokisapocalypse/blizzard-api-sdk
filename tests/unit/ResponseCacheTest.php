<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\SimpleCache\CacheInterface;
use RuntimeException;

#[CoversClass(ResponseCache::class)]
class ResponseCacheTest extends TestCase
{
    /**
     * Checks that a response is null before it's saved and comes back unchanged after, even an empty one.
     *
     * @return void
     */
    public function testReturnsSavedResponse(): void
    {
        $cache = new ResponseCache(new ArrayCache());
        $params = ['namespace' => 'static-us'];

        $this->assertNull($cache->get(Region::Us, '/item/1', $params));

        $cache->set(Region::Us, '/item/1', $params, ['id' => 1]);
        $cache->set(Region::Us, '/item/2', $params, []);

        $this->assertSame(['id' => 1], $cache->get(Region::Us, '/item/1', $params));
        $this->assertSame([], $cache->get(Region::Us, '/item/2', $params));
    }

    /**
     * Lists the namespaces that are cached, with the default seconds each is kept.
     *
     * @return array<string, array{string, int}>
     */
    public static function ttlProvider(): array
    {
        return [
            'static' => ['static-us', 86400],
            'static classic' => ['static-classic1x-us', 86400],
            'dynamic' => ['dynamic-us', 3600],
        ];
    }

    /**
     * Checks that a response is kept until its namespace's time is up.
     *
     * @param string $namespace the request's namespace
     * @param int $ttl the seconds it should be kept
     * @return void
     */
    #[DataProvider('ttlProvider')]
    public function testResponseExpires(string $namespace, int $ttl): void
    {
        $store = new ArrayCache();
        $cache = new ResponseCache($store);
        $params = ['namespace' => $namespace];
        $cache->set(Region::Us, '/path', $params, ['id' => 1]);

        $store->advance($ttl - 1);
        $this->assertSame(['id' => 1], $cache->get(Region::Us, '/path', $params));

        $store->advance(1);
        $this->assertNull($cache->get(Region::Us, '/path', $params));
    }

    /**
     * Checks that a time of 0 turns caching off for that kind of data only.
     *
     * @return void
     */
    public function testZeroTtlTurnsCachingOff(): void
    {
        $store = new ArrayCache();
        $cache = new ResponseCache($store, staticTtl: 60, dynamicTtl: 0);
        $cache->set(Region::Us, '/path', ['namespace' => 'dynamic-us'], ['id' => 1]);

        $this->assertSame([], $store->keys());

        $cache->set(Region::Us, '/path', ['namespace' => 'static-us'], ['id' => 1]);

        $this->assertCount(1, $store->keys());
    }

    /**
     * Checks that profile responses, and ones with no namespace, never reach the cache.
     *
     * @return void
     */
    public function testNeverCachesProfiles(): void
    {
        $store = $this->createMock(CacheInterface::class);
        $store->expects($this->never())->method('get');
        $store->expects($this->never())->method('set');
        $cache = new ResponseCache($store);

        foreach ([['namespace' => 'profile-us'], ['namespace' => 'profile-classic-us'], []] as $params) {
            $cache->set(Region::Us, '/path', $params, ['id' => 1]);
            $this->assertNull($cache->get(Region::Us, '/path', $params));
        }
    }

    /**
     * Checks that requests differing in region, path, namespace, locale or another parameter are kept apart, and that
     * the order of the parameters doesn't matter.
     *
     * @return void
     */
    public function testKeepsRequestsApart(): void
    {
        $store = new ArrayCache();
        $cache = new ResponseCache($store);
        $params = ['namespace' => 'static-us', 'locale' => 'en_US'];

        $cache->set(Region::Us, '/item/1', $params, []);
        $cache->set(Region::Eu, '/item/1', $params, []);
        $cache->set(Region::Us, '/item/2', $params, []);
        $cache->set(Region::Us, '/item/1', ['namespace' => 'static-classic-us', 'locale' => 'en_US'], []);
        $cache->set(Region::Us, '/item/1', ['namespace' => 'static-us', 'locale' => 'de_DE'], []);
        $cache->set(Region::Us, '/item/1', ['namespace' => 'static-us'], []);
        $cache->set(Region::Us, '/item/1', $params + ['_page' => '2'], []);
        $this->assertCount(7, $store->keys());

        $cache->set(Region::Us, '/item/1', array_reverse($params, true), []);
        $this->assertCount(7, $store->keys());
    }

    /**
     * Checks that keys have only the characters and length PSR-16 says every cache must accept.
     *
     * @return void
     */
    public function testKeysAreValid(): void
    {
        $store = new ArrayCache();
        (new ResponseCache($store))->set(Region::Us, '/item/{1}:@', ['namespace' => 'static-us'], []);

        $this->assertMatchesRegularExpression('/^[A-Za-z0-9_.]{1,64}$/', $store->keys()[0]);
    }

    /**
     * Checks that a cache whose server is down, which throws its own exceptions, counts as empty.
     *
     * @return void
     */
    public function testIgnoresCacheFailures(): void
    {
        $store = $this->createMock(CacheInterface::class);
        $store->expects($this->once())->method('get')->willThrowException(new RuntimeException('Connection refused'));
        $store->expects($this->once())->method('set')->willThrowException(new RuntimeException('Connection refused'));
        $cache = new ResponseCache($store);
        $params = ['namespace' => 'static-us'];

        $cache->set(Region::Us, '/path', $params, ['id' => 1]);

        $this->assertNull($cache->get(Region::Us, '/path', $params));
    }

    /**
     * Checks that something in the cache that isn't a response is ignored.
     *
     * @return void
     */
    public function testIgnoresUnexpectedValue(): void
    {
        $store = $this->createStub(CacheInterface::class);
        $store->method('get')->willReturn('not a response');

        $this->assertNull((new ResponseCache($store))->get(Region::Us, '/path', ['namespace' => 'static-us']));
    }

    /**
     * Lists pairs of static and dynamic times where one is negative.
     *
     * @return array<string, array{int, int}>
     */
    public static function negativeTtlProvider(): array
    {
        return ['static' => [-1, 60], 'dynamic' => [60, -1]];
    }

    /**
     * Checks that a negative time is rejected.
     *
     * @param int $staticTtl seconds to keep static data
     * @param int $dynamicTtl seconds to keep dynamic data
     * @return void
     */
    #[DataProvider('negativeTtlProvider')]
    public function testRejectsNegativeTtl(int $staticTtl, int $dynamicTtl): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ResponseCache(new ArrayCache(), $staticTtl, $dynamicTtl);
    }
}
