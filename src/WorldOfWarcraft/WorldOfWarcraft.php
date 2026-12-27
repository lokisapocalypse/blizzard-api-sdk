<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Adapter;
use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\GameVersion;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\OAuth\TokenProvider;
use Fusani\Blizzard\Region;
use Fusani\Blizzard\ResponseCache;
use Generator;
use InvalidArgumentException;

/**
 * Base for the World of Warcraft api services: sends requests with an app token and retries once on a 401.
 */
abstract class WorldOfWarcraft
{
    /** Query parameters a search sets itself, so they can't be used as criteria. */
    private const array RESERVED_SEARCH_PARAMS = ['namespace', 'locale', 'orderby', '_page', '_pageSize'];

    /** @var Adapter\Adapter connection to the api */
    protected Adapter\Adapter $apiAdapter;

    /** @var TokenProvider gets and reuses access tokens */
    protected TokenProvider $tokens;

    /** @var string|null locale names come back in, e.g. `en_US`, or null for every locale */
    protected ?string $locale;

    /** @var GameVersion version of the game the data is for */
    protected GameVersion $gameVersion;

    /** @var ResponseCache|null keeps game data responses, or null to request them every time */
    private ?ResponseCache $responseCache = null;

    /**
     * Build the service from its api adapter and token provider.
     *
     * @param Adapter\Adapter $apiAdapter connection to the api
     * @param TokenProvider $tokens gets and reuses access tokens
     * @param Locale|string|null $locale locale names come back in, or null for an object of every locale. A string, e.g.
     *     `en_US`, is deprecated since 2.5.0 and won't be accepted in 3.0: pass a Locale instead
     * @param GameVersion $gameVersion version of the game the data is for
     * @param ResponseCache|null $responseCache keeps game data responses, or null to request them every time
     */
    public function __construct(
        Adapter\Adapter $apiAdapter,
        TokenProvider $tokens,
        Locale|string|null $locale = null,
        GameVersion $gameVersion = GameVersion::Retail,
        ?ResponseCache $responseCache = null
    ) {
        $this->apiAdapter = $apiAdapter;
        $this->tokens = $tokens;
        $this->locale = $locale instanceof Locale ? $locale->value : $locale;
        $this->gameVersion = $gameVersion;
        $this->responseCache = $responseCache;
    }

    /**
     * Get a copy of this service that uses another locale. This service keeps its own.
     *
     * @param Locale|null $locale locale names come back in, or null for an object of every locale
     * @return static
     */
    public function inLocale(?Locale $locale): static
    {
        $service = clone $this;
        $service->locale = $locale?->value;

        return $service;
    }

    /**
     * Build the path of a character profile endpoint, lowercasing the realm slug and name as the api requires.
     *
     * The realm is left out for a version of the game that has none.
     *
     * @param string $realm the realm's slug, e.g. `aerie-peak`, ignored for WoW Forever, which has no realms
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $endpoint what comes after the character, e.g. `/collections/pets`, or `''` for the profile
     *     summary
     * @return string
     * @throws NotFoundException if the realm or name is `.` or `..`
     */
    protected function characterPath(string $realm, string $character, string $endpoint): string
    {
        $realmPath = $this->gameVersion->hasRealms() ? $this->pathSegment($realm) . '/' : '';

        return '/profile/wow/character/' . $realmPath . $this->pathSegment($character) . $endpoint;
    }

    /**
     * Lowercase and encode one part of a path, such as a character name, so it can't reach outside that part.
     *
     * @param string $value the realm slug, character name, guild slug or PvP bracket, not encoded
     * @return string
     * @throws NotFoundException if the value is `.` or `..`: encoding can't make them safe, and nothing has them as a name
     */
    protected function pathSegment(string $value): string
    {
        if ($value === '.' || $value === '..') {
            throw new NotFoundException(sprintf('"%s" is not a valid name or slug.', $value), 404);
        }

        return rawurlencode(mb_strtolower($value));
    }

    /**
     * Get a response from the cache if there is one, or from the api with an app token.
     *
     * @param Region $region the region whose api the request goes to
     * @param string $path the path where the request will be made
     * @param array<string, string> $params the query parameters that will be sent
     * @return array<mixed> the decoded response
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    protected function fetch(Region $region, string $path, array $params): array
    {
        $params = $this->withLocale($params);
        $response = $this->responseCache?->get($region, $path, $params);

        if ($response === null) {
            $response = $this->send($region, $path, $params);
            $this->responseCache?->set($region, $path, $params, $response);
        }

        return $response;
    }

    /**
     * Get one page of a search's results.
     *
     * @param Region $region the region whose api the request goes to
     * @param string $type the kind of document to search, as it is in the path, e.g. `item`
     * @param string $namespace the namespace to search
     * @param array<string, string|int|bool> $criteria the values to look for, by field
     * @param string|null $orderBy the fields to sort by, e.g. `level:desc,id`, or null for the api's own order
     * @param int $page the page to get, from 1
     * @param int $pageSize how many results to put on a page, from 1 to 1,000
     * @return array<mixed> the page, with its results in `results` and the number of pages in `pageCount`
     * @throws InvalidArgumentException if the criteria include a parameter the search sets itself
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    protected function fetchSearchPage(
        Region $region,
        string $type,
        string $namespace,
        array $criteria,
        ?string $orderBy,
        int $page,
        int $pageSize
    ): array {
        $params = $this->searchParams($criteria);
        $params['namespace'] = $namespace;
        $params['_page'] = (string) $page;
        $params['_pageSize'] = (string) $pageSize;

        if ($orderBy !== null) {
            $params['orderby'] = $orderBy;
        }

        return $this->fetch($region, "/data/wow/search/$type", $params);
    }

    /**
     * Get every result of a search, in order of ID, requesting more only when they're needed.
     *
     * The criteria are checked right away, not when the first result is read.
     *
     * @param Region $region the region whose api the requests go to
     * @param string $type the kind of document to search, as it is in the path, e.g. `item`
     * @param string $namespace the namespace to search
     * @param array<string, string|int|bool> $criteria the values to look for, by field, except `id`
     * @param int $pageSize how many results to request at a time, from 1 to 1,000
     * @return Generator<int, array<mixed>> the results, which throw the same exceptions as fetchSearchPage() when read
     * @throws InvalidArgumentException if the criteria include `id` or a parameter the search sets itself
     */
    protected function fetchSearchResults(
        Region $region,
        string $type,
        string $namespace,
        array $criteria,
        int $pageSize
    ): Generator {
        if (array_key_exists('id', $criteria)) {
            throw new InvalidArgumentException('Searching for every result uses "id" itself. Search by page instead.');
        }

        $this->searchParams($criteria);

        return $this->walkSearchResults($region, $type, $namespace, $criteria, $pageSize);
    }

    /**
     * Yield every result of a search, in order of ID.
     *
     * The api stops at 1,000 results however they're paged, so each request asks for the IDs after the last one instead
     * of the next page.
     *
     * @param Region $region the region whose api the requests go to
     * @param string $type the kind of document to search, as it is in the path, e.g. `item`
     * @param string $namespace the namespace to search
     * @param array<string, string|int|bool> $criteria the values to look for, by field
     * @param int $pageSize how many results to request at a time, from 1 to 1,000
     * @return Generator<int, array<mixed>>
     * @throws AuthenticationException if a request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if a request fails for any other reason, or the results can't be followed
     */
    private function walkSearchResults(
        Region $region,
        string $type,
        string $namespace,
        array $criteria,
        int $pageSize
    ): Generator {
        $lastId = -1;

        do {
            $from = ['id' => sprintf('[%d,]', $lastId + 1)];
            $page = $this->fetchSearchPage($region, $type, $namespace, $criteria + $from, 'id', 1, $pageSize);
            $results = $page['results'] ?? null;

            if (!is_array($results)) {
                throw new BlizzardException('The search response has no list of results.');
            }

            foreach ($results as $result) {
                $data = is_array($result) ? $result['data'] ?? null : null;
                $id = is_array($data) ? $data['id'] ?? null : null;

                if (!is_array($result) || !is_int($id) || $id <= $lastId) {
                    throw new BlizzardException('The search results are not in order of ID, so the rest can\'t be found.');
                }

                $lastId = $id;

                yield $result;
            }

            // The api says how many results fit on the page, in case it ever allows fewer than were asked for.
            $maxPageSize = $page['maxPageSize'] ?? null;
            $fullPage = is_int($maxPageSize) ? min($maxPageSize, $pageSize) : $pageSize;
        } while ($results !== [] && count($results) >= $fullPage);
    }

    /**
     * Turn search criteria into query parameters.
     *
     * @param array<string, string|int|bool> $criteria the values to look for, by field
     * @return array<string, string>
     * @throws InvalidArgumentException if the criteria include a parameter the search sets itself
     */
    private function searchParams(array $criteria): array
    {
        $reserved = array_intersect(self::RESERVED_SEARCH_PARAMS, array_keys($criteria));

        if ($reserved !== []) {
            throw new InvalidArgumentException(sprintf('"%s" can\'t be used as search criteria.', reset($reserved)));
        }

        return array_map(
            static fn (string|int|bool $value): string => is_bool($value) ? ($value ? 'true' : 'false') : (string) $value,
            $criteria
        );
    }

    /**
     * Make a get request to the api, getting a new token and retrying once if the current one is rejected.
     *
     * @param Region $region the region whose api the request goes to
     * @param string $path the path where the request will be made
     * @param array<string, string> $params the query parameters that will be sent, including the locale
     * @return array<mixed> the decoded response
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    private function send(Region $region, string $path, array $params): array
    {
        try {
            return $this->apiAdapter->get($path, $params, $this->tokens->token($region), $region);
        } catch (AuthenticationException) {
            return $this->apiAdapter->get($path, $params, $this->tokens->refresh($region), $region);
        }
    }

    /**
     * Add the locale to a request's query parameters, if one is set.
     *
     * @param array<string, string> $params the query parameters
     * @return array<string, string>
     */
    protected function withLocale(array $params): array
    {
        if ($this->locale !== null) {
            $params['locale'] = $this->locale;
        }

        return $params;
    }
}
