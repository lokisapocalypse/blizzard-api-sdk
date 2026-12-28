<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Closure;
use Fusani\Blizzard\Adapter\Adapter;
use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\GameVersion;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\OAuth\AccessToken;
use Fusani\Blizzard\OAuth\TokenProvider;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Account::class)]
class AccountTest extends TestCase
{
    /** The redirect uri the tests sign in with. */
    private const REDIRECT_URI = 'https://example.com/callback';

    /**
     * Lists a call to each endpoint that takes a player's token, with the path it should request.
     *
     * @return array<string, array{Closure(Account, AccessToken, Region...): array<mixed>, string}>
     */
    public static function endpointProvider(): array
    {
        return [
            'characters' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->characters($t, ...$r),
                '/profile/user/wow',
            ],
            'protected character' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->protectedCharacter($t, 6, 12, ...$r),
                '/profile/user/wow/protected-character/6-12',
            ],
            'collections' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->collections($t, ...$r),
                '/profile/user/wow/collections',
            ],
            'decor' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->decor($t, ...$r),
                '/profile/user/wow/collections/decor',
            ],
            'heirlooms' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->heirlooms($t, ...$r),
                '/profile/user/wow/collections/heirlooms',
            ],
            'mounts' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->mounts($t, ...$r),
                '/profile/user/wow/collections/mounts',
            ],
            'pets' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->pets($t, ...$r),
                '/profile/user/wow/collections/pets',
            ],
            'toys' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->toys($t, ...$r),
                '/profile/user/wow/collections/toys',
            ],
            'transmogs' => [
                static fn (Account $a, AccessToken $t, Region ...$r): array => $a->transmogs($t, ...$r),
                '/profile/user/wow/collections/transmogs',
            ],
        ];
    }

    /**
     * Checks that an endpoint is requested with the player's token, for the given region, locale and game version.
     *
     * @param Closure(Account, AccessToken, Region...): array<mixed> $call requests the endpoint
     * @param string $path the path the request should go to
     * @return void
     */
    #[DataProvider('endpointProvider')]
    public function testEndpointUsesPlayerToken(Closure $call, string $path): void
    {
        $params = ['namespace' => 'profile-classicann-eu', 'locale' => 'en_US'];
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->with($path, $params, 'user-token', Region::Eu)
            ->willReturn(['a' => 1]);

        $account = new Account($api, $this->unusedTokens(), Locale::EnUs, GameVersion::ClassicAnniversary);

        $this->assertSame(['a' => 1], $call($account, $this->userToken(), Region::Eu));
    }

    /**
     * Checks that an endpoint is requested from the US when no region is given.
     *
     * @param Closure(Account, AccessToken, Region...): array<mixed> $call requests the endpoint
     * @param string $path the path the request should go to
     * @return void
     */
    #[DataProvider('endpointProvider')]
    public function testEndpointDefaultsToUs(Closure $call, string $path): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->with($path, ['namespace' => 'profile-us'], 'user-token', Region::Us)
            ->willReturn(['a' => 1]);

        $this->assertSame(['a' => 1], $call(new Account($api, $this->unusedTokens()), $this->userToken()));
    }

    /**
     * Checks that a rejected player's token throws, instead of being swapped for an app token that can't read accounts.
     *
     * @return void
     */
    public function testDoesNotRetryRejectedToken(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->willThrowException(new AuthenticationException('Unauthorized', 401));

        $this->expectException(AuthenticationException::class);

        (new Account($api, $this->unusedTokens()))->mounts($this->userToken());
    }

    /**
     * Checks that one code exchange is enough for several account requests.
     *
     * @return void
     */
    public function testOneTokenMakesSeveralRequests(): void
    {
        $tokens = $this->createMock(TokenProvider::class);
        $tokens->expects($this->once())
            ->method('userToken')
            ->with(Region::Us, 'code', self::REDIRECT_URI, 'wow.profile')
            ->willReturn($this->userToken());

        $api = $this->createMock(Adapter::class);
        $api->expects($this->exactly(2))
            ->method('get')
            ->with($this->anything(), $this->anything(), 'user-token')
            ->willReturn(['a' => 1]);

        $account = new Account($api, $tokens);
        $token = $account->token('code', self::REDIRECT_URI);

        $this->assertSame(['a' => 1], $account->characters($token));
        $this->assertSame(['a' => 1], $account->mounts($token));
    }

    /**
     * Checks that a code is exchanged with the given scope and region.
     *
     * @return void
     */
    public function testTokenUsesGivenScopeAndRegion(): void
    {
        $token = $this->userToken();
        $tokens = $this->createMock(TokenProvider::class);
        $tokens->expects($this->once())
            ->method('userToken')
            ->with(Region::Cn, 'code', self::REDIRECT_URI, 'openid wow.profile')
            ->willReturn($token);

        $account = new Account($this->createStub(Adapter::class), $tokens);

        $this->assertSame($token, $account->token('code', self::REDIRECT_URI, 'openid wow.profile', Region::Cn));
    }

    /**
     * Checks that the sign-in url has the state and asks for the account scope, unless another is given.
     *
     * @return void
     */
    public function testAuthorizeUrl(): void
    {
        $account = new Account($this->createStub(Adapter::class), new TokenProvider('id', 'secret'));

        $this->assertSame(
            'https://oauth.battle.net/authorize?response_type=code&client_id=id'
                . '&redirect_uri=https%3A%2F%2Fexample.com%2Fcallback&scope=wow.profile&state=random',
            $account->authorizeUrl(self::REDIRECT_URI, 'random')
        );
        $this->assertSame(
            'https://oauth.battlenet.com.cn/authorize?response_type=code&client_id=id'
                . '&redirect_uri=https%3A%2F%2Fexample.com%2Fcallback&scope=openid&state=random',
            $account->authorizeUrl(self::REDIRECT_URI, 'random', 'openid', Region::Cn)
        );
    }

    /**
     * Checks that the deprecated getCharacters() still exchanges the code and fetches the account profile.
     *
     * @return void
     */
    public function testGetCharactersStillWorks(): void
    {
        $tokens = $this->createMock(TokenProvider::class);
        $tokens->expects($this->once())
            ->method('userToken')
            ->with(Region::Eu, 'code', self::REDIRECT_URI, 'wow.profile')
            ->willReturn($this->userToken());

        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->with('/profile/user/wow', ['namespace' => 'profile-eu'], 'user-token', Region::Eu)
            ->willReturn(['wow_accounts' => []]);

        $account = new Account($api, $tokens);

        $this->assertSame(['wow_accounts' => []], $account->getCharacters('code', self::REDIRECT_URI, Region::Eu));
    }

    /**
     * Checks that the deprecated getCharacters() throws for a rejected code without calling the api.
     *
     * @return void
     */
    public function testGetCharactersThrowsWhenCodeIsRejected(): void
    {
        $tokens = $this->createStub(TokenProvider::class);
        $tokens->method('userToken')->willThrowException(new AuthenticationException('Unauthorized', 401));

        $api = $this->createMock(Adapter::class);
        $api->expects($this->never())->method('get');

        $this->expectException(AuthenticationException::class);

        (new Account($api, $tokens))->getCharacters('expired-code', self::REDIRECT_URI);
    }

    /**
     * Builds a token provider that fails the test if it's asked for an app token.
     *
     * @return TokenProvider
     */
    private function unusedTokens(): TokenProvider
    {
        $tokens = $this->createMock(TokenProvider::class);
        $tokens->expects($this->never())->method('token');
        $tokens->expects($this->never())->method('refresh');

        return $tokens;
    }

    /**
     * Builds a player's token.
     *
     * @return AccessToken
     */
    private function userToken(): AccessToken
    {
        return new AccessToken('user-token', time() + 3600);
    }
}
