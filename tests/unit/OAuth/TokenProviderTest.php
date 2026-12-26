<?php

declare(strict_types=1);

namespace Fusani\Blizzard\OAuth;

use Fusani\Blizzard\Adapter\Adapter;
use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\SimpleCache\CacheInterface;
use RuntimeException;

#[CoversClass(TokenProvider::class)]
#[CoversClass(AccessToken::class)]
class TokenProviderTest extends TestCase
{
    /**
     * Token requests the provider sent, in order.
     *
     * @var list<array{url: string, path: string, params: array<string, string>}>
     */
    protected array $requests = [];

    /**
     * Builds a provider whose OAuth servers return the given token responses in order.
     *
     * @param list<array<mixed>> $responses the token responses to return
     * @param CacheInterface|null $cache the cache to give the provider
     * @return TokenProvider
     */
    protected function providerReturning(array $responses, ?CacheInterface $cache = null): TokenProvider
    {
        $factory = function (string $url) use (&$responses): Adapter {
            $adapter = $this->createStub(Adapter::class);
            $adapter->method('post')->willReturnCallback(
                function (string $path, array $params) use ($url, &$responses): array {
                    /** @var array<string, string> $params */
                    $this->requests[] = ['url' => $url, 'path' => $path, 'params' => $params];

                    return array_shift($responses) ?? [];
                }
            );

            return $adapter;
        };

        return new TokenProvider('id', 'secret', $cache, $factory);
    }

    /**
     * Builds a provider whose OAuth server always fails.
     *
     * @param BlizzardException $exception what every token request throws
     * @return TokenProvider
     */
    protected function providerThrowing(BlizzardException $exception): TokenProvider
    {
        $adapter = $this->createStub(Adapter::class);
        $adapter->method('post')->willThrowException($exception);

        return new TokenProvider('id', 'secret', null, static fn (string $url): Adapter => $adapter);
    }

    /**
     * Checks that a client-credentials token is requested from the current OAuth host.
     *
     * @return void
     */
    public function testRequestsClientCredentialsToken(): void
    {
        $provider = $this->providerReturning([['access_token' => 'abc', 'expires_in' => 86399]]);

        $this->assertSame('abc', $provider->token(Region::Us));
        $this->assertSame([[
            'url' => 'https://oauth.battle.net',
            'path' => '/token',
            'params' => ['grant_type' => 'client_credentials', 'client_id' => 'id', 'client_secret' => 'secret'],
        ]], $this->requests);
    }

    /**
     * Checks that the token is reused until it expires, including by regions sharing the OAuth host.
     *
     * @return void
     */
    public function testReusesTokenAcrossSharedRegions(): void
    {
        $provider = $this->providerReturning([['access_token' => 'abc', 'expires_in' => 86399]]);

        $this->assertSame('abc', $provider->token(Region::Us));
        $this->assertSame('abc', $provider->token(Region::Eu));
        $this->assertSame('abc', $provider->token(Region::Tw));
        $this->assertCount(1, $this->requests);
    }

    /**
     * Checks that China gets its own token from its own OAuth host.
     *
     * @return void
     */
    public function testChinaHasItsOwnToken(): void
    {
        $provider = $this->providerReturning([
            ['access_token' => 'global', 'expires_in' => 86399],
            ['access_token' => 'china', 'expires_in' => 86399],
        ]);

        $this->assertSame('global', $provider->token(Region::Us));
        $this->assertSame('china', $provider->token(Region::Cn));
        $this->assertCount(2, $this->requests);
        $this->assertSame('https://oauth.battlenet.com.cn', $this->requests[1]['url']);
    }

    /**
     * Checks that an expired token is replaced on the next use instead of being sent.
     *
     * @return void
     */
    public function testReplacesExpiredToken(): void
    {
        $provider = $this->providerReturning([
            ['access_token' => 'short', 'expires_in' => AccessToken::EXPIRY_MARGIN_SECONDS],
            ['access_token' => 'long', 'expires_in' => 86399],
        ]);

        $this->assertSame('short', $provider->refresh(Region::Us));
        $this->assertSame('long', $provider->token(Region::Us));
        $this->assertCount(2, $this->requests);
    }

    /**
     * Checks that refresh() always gets a new token, even when the current one hasn't expired.
     *
     * @return void
     */
    public function testRefreshReplacesToken(): void
    {
        $provider = $this->providerReturning([
            ['access_token' => 'old', 'expires_in' => 86399],
            ['access_token' => 'new', 'expires_in' => 86399],
        ]);

        $this->assertSame('old', $provider->token(Region::Us));
        $this->assertSame('new', $provider->refresh(Region::Us));
        $this->assertSame('new', $provider->token(Region::Us));
        $this->assertCount(2, $this->requests);
    }

    /**
     * Checks that a token in the cache is used without asking the OAuth server.
     *
     * @return void
     */
    public function testUsesCachedToken(): void
    {
        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->with($this->matchesRegularExpression('/^fusani_blizzard\.token\.[0-9a-f]{32}$/'))
            ->willReturn((new AccessToken('cached', time() + 3600))->toArray());

        $provider = $this->providerReturning([], $cache);

        $this->assertSame('cached', $provider->token(Region::Us));
        $this->assertSame('cached', $provider->token(Region::Us));
        $this->assertSame([], $this->requests);
    }

    /**
     * Checks that a new token is saved in the cache until just before it expires.
     *
     * @return void
     */
    public function testStoresNewTokenInCache(): void
    {
        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturn(null);
        $cache->expects($this->once())
            ->method('set')
            ->with(
                $this->stringStartsWith('fusani_blizzard.token.'),
                $this->callback(fn (mixed $data): bool => is_array($data) && $data['value'] === 'abc'),
                $this->logicalAnd($this->greaterThan(3500), $this->lessThanOrEqual(3600 - 60))
            )
            ->willReturn(true);

        $provider = $this->providerReturning([['access_token' => 'abc', 'expires_in' => 3600]], $cache);

        $this->assertSame('abc', $provider->token(Region::Us));
    }

    /**
     * Checks that the sign-in url is on the region's OAuth host, with every value encoded and no client secret.
     *
     * @return void
     */
    public function testAuthorizeUrl(): void
    {
        $provider = $this->providerReturning([]);
        $redirectUri = 'https://example.com/callback?a=1&b=2';

        $this->assertSame(
            'https://oauth.battle.net/authorize?response_type=code&client_id=id'
                . '&redirect_uri=https%3A%2F%2Fexample.com%2Fcallback%3Fa%3D1%26b%3D2'
                . '&scope=openid%20wow.profile&state=x%26y',
            $provider->authorizeUrl(Region::Eu, $redirectUri, 'openid wow.profile', 'x&y')
        );
        $this->assertStringStartsWith(
            'https://oauth.battlenet.com.cn/authorize?',
            $provider->authorizeUrl(Region::Cn, $redirectUri, 'wow.profile', 'state')
        );
        $this->assertSame([], $this->requests);
    }

    /**
     * Checks that a user token comes back with its expiry, and is never cached or used as the app's token.
     *
     * @return void
     */
    public function testUserToken(): void
    {
        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturn(null);
        $cache->expects($this->once())
            ->method('set')
            ->with($this->anything(), $this->callback(
                fn (mixed $data): bool => is_array($data) && $data['value'] === 'app'
            ))
            ->willReturn(true);
        $provider = $this->providerReturning([
            ['access_token' => 'user', 'expires_in' => 86399],
            ['access_token' => 'app', 'expires_in' => 86399],
        ], $cache);

        $before = time();
        $token = $provider->userToken(Region::Us, 'code', 'https://example.com/callback', 'wow.profile');

        $this->assertSame('user', $token->value());
        $this->assertGreaterThanOrEqual($before + 86399, $token->expiresAt());
        $this->assertLessThanOrEqual(time() + 86399, $token->expiresAt());
        $this->assertSame('app', $provider->token(Region::Us));
    }

    /**
     * Checks that a rejected code, which OAuth servers answer with a 400, throws the same exception as a 401.
     *
     * @return void
     */
    public function testUserTokenThrowsAuthenticationExceptionForRejectedCode(): void
    {
        $body = ['error' => 'invalid_grant'];
        $rejection = new BlizzardException('Bad Request', 400, null, $body);

        try {
            $this->providerThrowing($rejection)->userToken(Region::Us, 'used', 'https://example.com', 'wow.profile');
            $this->fail('A rejected code should throw.');
        } catch (AuthenticationException $e) {
            $this->assertSame(400, $e->getCode());
            $this->assertSame('Bad Request', $e->getMessage());
            $this->assertSame($body, $e->getResponseBody());
            $this->assertSame($rejection, $e->getPrevious());
        }
    }

    /**
     * Checks that any other failed exchange throws the original exception.
     *
     * @return void
     */
    public function testUserTokenKeepsOtherErrors(): void
    {
        $error = new BlizzardException('Bad Request', 400, null, ['error' => 'invalid_scope']);

        try {
            $this->providerThrowing($error)->userToken(Region::Us, 'code', 'https://example.com', 'wrong');
            $this->fail('A failed exchange should throw.');
        } catch (BlizzardException $e) {
            $this->assertSame($error, $e);
        }
    }

    /**
     * Checks that the deprecated exchange still returns the token's value, from the region's OAuth host.
     *
     * @return void
     */
    public function testExchangeAuthorizationCode(): void
    {
        $provider = $this->providerReturning([['access_token' => 'user', 'expires_in' => 86399]]);

        $token = $provider->exchangeAuthorizationCode(Region::Cn, 'code', 'https://example.com/callback', 'wow.profile');

        $this->assertSame('user', $token);
        $this->assertSame([[
            'url' => 'https://oauth.battlenet.com.cn',
            'path' => '/token',
            'params' => [
                'grant_type' => 'authorization_code',
                'code' => 'code',
                'redirect_uri' => 'https://example.com/callback',
                'scope' => 'wow.profile',
                'client_id' => 'id',
                'client_secret' => 'secret',
            ],
        ]], $this->requests);
    }

    /**
     * Checks that a response without a token throws instead of sending requests with no token.
     *
     * @return void
     */
    public function testThrowsWithoutToken(): void
    {
        $provider = $this->providerReturning([['error' => 'invalid_client']]);

        $this->expectException(BlizzardException::class);

        $provider->token(Region::Us);
    }

    /**
     * Checks that the token's key has only the characters and length PSR-16 says every cache must accept.
     *
     * @return void
     */
    public function testCacheKeyIsValid(): void
    {
        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('set')
            ->with($this->matchesRegularExpression('/^[A-Za-z0-9_.]{1,64}$/'))
            ->willReturn(true);

        $this->providerReturning([['access_token' => 'abc', 'expires_in' => 3600]], $cache)->token(Region::Us);
    }

    /**
     * Checks that a cache that can't be read, such as one whose server is down, is skipped and a new token requested.
     *
     * @return void
     */
    public function testIgnoresCacheReadErrors(): void
    {
        $cache = $this->createStub(CacheInterface::class);
        $cache->method('get')->willThrowException(new RuntimeException('Connection refused'));

        $provider = $this->providerReturning([['access_token' => 'abc', 'expires_in' => 3600]], $cache);

        $this->assertSame('abc', $provider->token(Region::Us));
    }

    /**
     * Checks that a cache that can't be written to doesn't stop the new token from being used.
     *
     * @return void
     */
    public function testIgnoresCacheWriteErrors(): void
    {
        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturn(null);
        $cache->expects($this->once())
            ->method('set')
            ->willThrowException(new RuntimeException('Connection refused'));

        $provider = $this->providerReturning([['access_token' => 'abc', 'expires_in' => 3600]], $cache);

        $this->assertSame('abc', $provider->token(Region::Us));
    }

    /**
     * Checks that a token that is already inside the expiry margin isn't saved in the cache.
     *
     * @return void
     */
    public function testDoesNotCacheExpiringToken(): void
    {
        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturn(null);
        $cache->expects($this->never())->method('set');

        $provider = $this->providerReturning([['access_token' => 'abc', 'expires_in' => 30]], $cache);

        $this->assertSame('abc', $provider->token(Region::Us));
    }
}
