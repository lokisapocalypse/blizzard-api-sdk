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

/**
 * Base for the World of Warcraft api services: sends requests with an app token and retries once on a 401.
 */
abstract class WorldOfWarcraft
{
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
