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
use InvalidArgumentException;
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

    /**
     * Builds a service whose api answers searches with the given pages, in order, and records what was asked for.
     *
     * @param list<array<mixed>> $pages the responses, one for each request
     * @param list<array<string, string>> $sent filled with each request's query parameters
     * @return TestService
     */
    protected function searchService(array $pages, array &$sent): TestService
    {
        $api = $this->createStub(Adapter::class);
        $api->method('get')->willReturnCallback(
            static function (string $path, array $params) use (&$pages, &$sent): array {
                /** @var array<string, string> $params */
                $sent[] = $params;

                return array_shift($pages) ?? throw new BlizzardException('There was a request too many.');
            }
        );

        $tokens = $this->createStub(TokenProvider::class);
        $tokens->method('token')->willReturn('token');

        return $this->service($api, $tokens);
    }

    /**
     * Builds search results with the given IDs.
     *
     * @param list<int> $ids the IDs
     * @return list<array{data: array{id: int}}>
     */
    protected function resultsWithIds(array $ids): array
    {
        return array_map(static fn (int $id): array => ['data' => ['id' => $id]], $ids);
    }

    /**
     * Checks that criteria that aren't strings are sent the way the api writes them.
     *
     * @return void
     */
    public function testSearchConvertsCriteria(): void
    {
        $sent = [];
        $this->searchService([['results' => []]], $sent)->page(['level' => 60, 'on' => true, 'off' => false, 'id!' => '1||2']);

        $this->assertSame([[
            'level' => '60',
            'on' => 'true',
            'off' => 'false',
            'id!' => '1||2',
            'namespace' => 'static-us',
            '_page' => '1',
            '_pageSize' => '100',
        ]], $sent);
    }

    /**
     * Checks that getting every result goes on from the last ID while pages are full, and stops at one that isn't.
     *
     * @return void
     */
    public function testSearchResultsContinueAfterFullPage(): void
    {
        $sent = [];
        $service = $this->searchService([
            ['maxPageSize' => 1000, 'results' => $this->resultsWithIds(range(1, 1000))],
            ['maxPageSize' => 1000, 'results' => $this->resultsWithIds(range(1005, 2004))],
            ['maxPageSize' => 1000, 'results' => $this->resultsWithIds([3000])],
        ], $sent);

        $results = iterator_to_array($service->results(['level' => 60]));

        $this->assertSame($this->resultsWithIds([...range(1, 1000), ...range(1005, 2004), 3000]), $results);
        $this->assertSame(['[0,]', '[1001,]', '[2005,]'], array_column($sent, 'id'));
        $this->assertSame(['60', '60', '60'], array_column($sent, 'level'));
        $this->assertSame(['1', '1', '1'], array_column($sent, '_page'));
    }

    /**
     * Checks that getting every result doesn't stop early if the api puts fewer on a page than were asked for.
     *
     * @return void
     */
    public function testSearchResultsContinueAfterSmallerFullPage(): void
    {
        $sent = [];
        $service = $this->searchService([
            ['maxPageSize' => 2, 'results' => $this->resultsWithIds([1, 2])],
            ['maxPageSize' => 2, 'results' => []],
        ], $sent);

        $this->assertCount(2, iterator_to_array($service->results([])));
        $this->assertCount(2, $sent);
    }

    /**
     * Checks that a search that finds nothing yields nothing, after one request.
     *
     * @return void
     */
    public function testSearchResultsCanBeEmpty(): void
    {
        $sent = [];
        $service = $this->searchService([['maxPageSize' => 0, 'results' => []]], $sent);

        $this->assertSame([], iterator_to_array($service->results([])));
        $this->assertCount(1, $sent);
    }

    /**
     * Checks that nothing is requested until the results are read.
     *
     * @return void
     */
    public function testSearchResultsAreNotRequestedUntilRead(): void
    {
        $sent = [];
        $this->searchService([], $sent)->results([]);

        $this->assertSame([], $sent);
    }

    /**
     * Checks that reading the first result doesn't request the ones after its page.
     *
     * @return void
     */
    public function testSearchResultsAreRequestedAsTheyAreRead(): void
    {
        $sent = [];
        $service = $this->searchService([['results' => $this->resultsWithIds(range(1, 1000))]], $sent);

        $this->assertSame(['data' => ['id' => 1]], $service->results([])->current());
        $this->assertCount(1, $sent);
    }

    /**
     * Lists search responses that every result can't be found from.
     *
     * @return array<string, array{array<mixed>}>
     */
    public static function brokenSearchProvider(): array
    {
        return [
            'no results' => [[]],
            'result without an id' => [['results' => [['data' => []]]]],
            'result without data' => [['results' => ['item']]],
            'results out of order' => [['results' => [['data' => ['id' => 2]], ['data' => ['id' => 1]]]]],
        ];
    }

    /**
     * Checks that a response that can't be followed throws, instead of leaving results out or never ending.
     *
     * @param array<mixed> $response the search response
     * @return void
     */
    #[DataProvider('brokenSearchProvider')]
    public function testSearchResultsRejectBrokenResponse(array $response): void
    {
        $sent = [];
        $results = $this->searchService([$response], $sent)->results([]);

        $this->expectException(BlizzardException::class);

        iterator_to_array($results);
    }

    /**
     * Lists parameters that searches set themselves.
     *
     * @return array<string, array{string}>
     */
    public static function reservedSearchParamProvider(): array
    {
        return [
            'namespace' => ['namespace'],
            'locale' => ['locale'],
            'order' => ['orderby'],
            'page' => ['_page'],
            'page size' => ['_pageSize'],
        ];
    }

    /**
     * Checks that both kinds of search reject criteria they set themselves, before anything is read or sent.
     *
     * @param string $param the parameter to use as criteria
     * @return void
     */
    #[DataProvider('reservedSearchParamProvider')]
    public function testSearchRejectsReservedCriteria(string $param): void
    {
        $sent = [];
        $service = $this->searchService([], $sent);
        $rejected = 0;

        foreach ([$service->page(...), $service->results(...)] as $search) {
            try {
                $search([$param => 'x']);
            } catch (InvalidArgumentException) {
                $rejected++;
            }
        }

        $this->assertSame(2, $rejected);
        $this->assertSame([], $sent);
    }

    /**
     * Checks that getting every result rejects an ID, which it uses itself, but searching by page doesn't.
     *
     * @return void
     */
    public function testOnlySearchingForEveryResultRejectsId(): void
    {
        $sent = [];
        $service = $this->searchService([['results' => []]], $sent);
        $service->page(['id' => 5]);

        $this->assertSame('5', $sent[0]['id'] ?? null);
        $this->expectException(InvalidArgumentException::class);

        $service->results(['id' => 5]);
    }

    /**
     * Checks that getting every result uses the given page size, and goes on after a page that has that many.
     *
     * @return void
     */
    public function testSearchResultsUsePageSize(): void
    {
        $sent = [];
        $service = $this->searchService([
            ['maxPageSize' => 1000, 'results' => $this->resultsWithIds([1, 2])],
            ['maxPageSize' => 1000, 'results' => $this->resultsWithIds([3])],
        ], $sent);

        $this->assertSame($this->resultsWithIds([1, 2, 3]), iterator_to_array($service->results([], 2)));
        $this->assertSame(['2', '2'], array_column($sent, '_pageSize'));
    }
}
