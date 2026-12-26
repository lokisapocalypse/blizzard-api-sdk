<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Adapter\Adapter;
use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\GameVersion;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\OAuth\TokenProvider;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(WorldOfWarcraft::class)]
class WorldOfWarcraftTest extends TestCase
{
    /**
     * Builds a service that exposes the base class's fetch().
     *
     * @param Adapter $api the api adapter
     * @param TokenProvider $tokens the token provider
     * @param Locale|string|null $locale the locale to send, if any
     * @return TestService
     */
    protected function service(Adapter $api, TokenProvider $tokens, Locale|string|null $locale = null): TestService
    {
        return new TestService($api, $tokens, $locale);
    }

    /**
     * Checks that a request is sent with the region's app token and its response returned unchanged.
     *
     * @return void
     */
    public function testFetchSendsToken(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->with('/path', ['namespace' => 'static-eu'], 'token', Region::Eu)
            ->willReturn(['id' => 1]);

        $tokens = $this->createMock(TokenProvider::class);
        $tokens->expects($this->once())->method('token')->with(Region::Eu)->willReturn('token');

        $this->assertSame(['id' => 1], $this->service($api, $tokens)->request(Region::Eu, '/path', [
            'namespace' => 'static-eu',
        ]));
    }

    /**
     * Checks that a subclass that sets its own properties, without the parent's constructor, can still send requests.
     *
     * @return void
     */
    public function testFetchWorksWithoutParentConstructor(): void
    {
        $api = $this->createStub(Adapter::class);
        $api->method('get')->willReturn(['id' => 1]);
        $tokens = $this->createStub(TokenProvider::class);
        $tokens->method('token')->willReturn('token');

        $service = new class ($api, $tokens) extends TestService {
            /**
             * Set the properties without calling the parent.
             *
             * @param Adapter $api the api adapter
             * @param TokenProvider $tokens the token provider
             */
            public function __construct(Adapter $api, TokenProvider $tokens)
            {
                $this->apiAdapter = $api;
                $this->tokens = $tokens;
                $this->locale = null;
            }
        };

        $this->assertSame(['id' => 1], $service->request(Region::Us, '/path', ['namespace' => 'static-us']));
    }

    /**
     * Lists ways to set a locale on a service, with the query parameters it should send.
     *
     * @return array<string, array{Locale|string|null, array<string, string>}>
     */
    public static function localeProvider(): array
    {
        return [
            'enum' => [Locale::EnUs, ['namespace' => 'static-us', 'locale' => 'en_US']],
            'string' => ['de_DE', ['namespace' => 'static-us', 'locale' => 'de_DE']],
            'unsupported string' => ['en-US', ['namespace' => 'static-us', 'locale' => 'en-US']],
            'none' => [null, ['namespace' => 'static-us']],
        ];
    }

    /**
     * Checks that the locale is added to the query parameters when one is set.
     *
     * @param Locale|string|null $locale the locale to give the service
     * @param array<string, string> $params the query parameters it should send
     * @return void
     */
    #[DataProvider('localeProvider')]
    public function testFetchSendsLocale(Locale|string|null $locale, array $params): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())->method('get')->with('/path', $params)->willReturn([]);

        $tokens = $this->createStub(TokenProvider::class);
        $tokens->method('token')->willReturn('token');

        $this->service($api, $tokens, $locale)->request(Region::Us, '/path', ['namespace' => 'static-us']);
    }

    /**
     * Checks that inLocale() changes the locale of the copy only, and that null asks for every locale.
     *
     * @return void
     */
    public function testInLocaleReturnsCopy(): void
    {
        $sent = [];
        $api = $this->createStub(Adapter::class);
        $api->method('get')->willReturnCallback(static function (string $path, array $params) use (&$sent): array {
            $sent[] = $params;

            return [];
        });

        $tokens = $this->createStub(TokenProvider::class);
        $tokens->method('token')->willReturn('token');

        $service = $this->service($api, $tokens, Locale::EnUs);
        $service->inLocale(Locale::FrFr)->request(Region::Us, '/path', []);
        $service->inLocale(null)->request(Region::Us, '/path', []);
        $service->request(Region::Us, '/path', []);

        $this->assertSame([['locale' => 'fr_FR'], [], ['locale' => 'en_US']], $sent);
    }

    /**
     * Checks that a rejected token is replaced once and the request retried.
     *
     * @return void
     */
    public function testFetchRefreshesRejectedToken(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->exactly(2))
            ->method('get')
            ->willReturnCallback(fn (string $path, array $params, ?string $token) => $token === 'new-token'
                ? ['tiers' => []]
                : throw new AuthenticationException('Unauthorized', 401));

        $tokens = $this->createMock(TokenProvider::class);
        $tokens->expects($this->once())->method('token')->with(Region::Kr)->willReturn('old-token');
        $tokens->expects($this->once())->method('refresh')->with(Region::Kr)->willReturn('new-token');

        $this->assertSame(['tiers' => []], $this->service($api, $tokens)->request(Region::Kr, '/path', []));
    }

    /**
     * Checks that a token that is still rejected after a refresh throws instead of retrying again.
     *
     * @return void
     */
    public function testFetchThrowsWhenRefreshedTokenIsRejected(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->exactly(2))
            ->method('get')
            ->willThrowException(new AuthenticationException('Unauthorized', 401));

        $tokens = $this->createMock(TokenProvider::class);
        $tokens->method('token')->willReturn('old-token');
        $tokens->expects($this->once())->method('refresh')->willReturn('new-token');

        $this->expectException(AuthenticationException::class);

        $this->service($api, $tokens)->request(Region::Us, '/path', []);
    }

    /**
     * Checks that a 404 is passed to the caller without refreshing the token.
     *
     * @return void
     */
    public function testFetchDoesNotRetryNotFound(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->willThrowException(new NotFoundException('Not Found', 404));

        $tokens = $this->createMock(TokenProvider::class);
        $tokens->method('token')->willReturn('token');
        $tokens->expects($this->never())->method('refresh');

        $this->expectException(NotFoundException::class);

        $this->service($api, $tokens)->request(Region::Us, '/path', []);
    }

    /**
     * Checks that any other failure is passed to the caller without refreshing the token.
     *
     * @return void
     */
    public function testFetchDoesNotRetryOtherFailures(): void
    {
        $api = $this->createMock(Adapter::class);
        $api->expects($this->once())
            ->method('get')
            ->willThrowException(new BlizzardException('Service Unavailable', 503));

        $tokens = $this->createMock(TokenProvider::class);
        $tokens->method('token')->willReturn('token');
        $tokens->expects($this->never())->method('refresh');

        $this->expectExceptionObject(new BlizzardException('Service Unavailable', 503));

        $this->service($api, $tokens)->request(Region::Us, '/path', []);
    }

    /**
     * Checks that character paths lowercase the realm slug and name, including accented letters, and encode them.
     *
     * @return void
     */
    public function testCharacterPathLowercasesRealmAndName(): void
    {
        $service = $this->service($this->createStub(Adapter::class), $this->createStub(TokenProvider::class));

        $this->assertSame(
            '/profile/wow/character/aerie-peak/%C3%A9owyn/collections/pets',
            $service->path('Aerie-Peak', 'Éowyn', '/collections/pets')
        );
    }

    /**
     * Checks that a WoW Forever character's path has no realm, even if one is given.
     *
     * @return void
     */
    public function testCharacterPathLeavesOutRealmForForever(): void
    {
        $service = new TestService(
            $this->createStub(Adapter::class),
            $this->createStub(TokenProvider::class),
            null,
            GameVersion::Forever
        );

        $expected = '/profile/wow/character/judgement-judy/reputations';

        $this->assertSame($expected, $service->path('', 'Judgement-Judy', '/reputations'));
        $this->assertSame($expected, $service->path('area-52', 'Judgement-Judy', '/reputations'));
    }

    /**
     * Lists characters that mean something in a url, with how each is encoded.
     *
     * @return array<string, array{string, string}>
     */
    public static function reservedCharacterProvider(): array
    {
        return [
            'question mark' => ['a?b', 'a%3Fb'],
            'hash' => ['a#b', 'a%23b'],
            'slash' => ['a/b', 'a%2Fb'],
            'percent' => ['a%2fb', 'a%252fb'],
            'parent folder' => ['../b', '..%2Fb'],
        ];
    }

    /**
     * Checks that a name or realm with url characters in it stays inside its own part of the path.
     *
     * @param string $value the name or realm
     * @param string $encoded the value as it should appear in the path
     * @return void
     */
    #[DataProvider('reservedCharacterProvider')]
    public function testCharacterPathEncodesRealmAndName(string $value, string $encoded): void
    {
        $service = $this->service($this->createStub(Adapter::class), $this->createStub(TokenProvider::class));

        $this->assertSame(
            "/profile/wow/character/area-52/$encoded/reputations",
            $service->path('area-52', $value, '/reputations')
        );
        $this->assertSame(
            "/profile/wow/character/$encoded/thrall/reputations",
            $service->path($value, 'thrall', '/reputations')
        );
    }

    /**
     * Lists realms and names where one of the two is a dot segment.
     *
     * @return array<string, array{string, string}>
     */
    public static function dotSegmentProvider(): array
    {
        return [
            'name is .' => ['area-52', '.'],
            'name is ..' => ['area-52', '..'],
            'realm is .' => ['.', 'thrall'],
            'realm is ..' => ['..', 'thrall'],
        ];
    }

    /**
     * Checks that a name or realm of `.` or `..`, which would change the path, is reported as not found.
     *
     * @param string $realm the realm
     * @param string $character the name
     * @return void
     */
    #[DataProvider('dotSegmentProvider')]
    public function testCharacterPathRejectsDotSegments(string $realm, string $character): void
    {
        $service = $this->service($this->createStub(Adapter::class), $this->createStub(TokenProvider::class));

        $this->expectException(NotFoundException::class);
        $this->expectExceptionCode(404);

        $service->path($realm, $character, '/reputations');
    }
}
