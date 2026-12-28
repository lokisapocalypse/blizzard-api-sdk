<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\OAuth\AccessToken;
use Fusani\Blizzard\Region;

/**
 * Battle.net sign-in, and the account profile endpoints that need the signed-in player's token.
 */
class Account extends WorldOfWarcraft
{
    /** The scope that lets an app read a player's World of Warcraft account. */
    public const DEFAULT_SCOPE = 'wow.profile';

    /**
     * Get the url to send a player to so they can sign in with Battle.net.
     *
     * Battle.net sends them back to the redirect uri with a `code` for token() and the same `state`.
     *
     * @param string $redirectUri where to send the player afterwards, registered in the Blizzard developer portal
     * @param string $state a random value to keep in the player's session and compare when they come back
     * @param string $scope the scopes to ask for, separated by spaces
     * @param Region $region the region the account is in
     * @return string
     */
    public function authorizeUrl(
        string $redirectUri,
        string $state,
        string $scope = self::DEFAULT_SCOPE,
        Region $region = Region::Us
    ): string {
        return $this->tokens->authorizeUrl($region, $redirectUri, $scope, $state);
    }

    /**
     * Exchange the authorization code from a player's sign-in for their token. A code can be used only once.
     *
     * @param string $code the authorization code from the OAuth redirect
     * @param string $redirectUri the redirect uri used to get the authorization code
     * @param string $scope the scopes that were asked for, separated by spaces
     * @param Region $region the region the account is in
     * @return AccessToken the player's token, which every other method takes until it expires
     * @throws AuthenticationException if the authorization code or the app's credentials are rejected
     * @throws NotFoundException if the OAuth server responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function token(
        string $code,
        string $redirectUri,
        string $scope = self::DEFAULT_SCOPE,
        Region $region = Region::Us
    ): AccessToken {
        return $this->tokens->userToken($region, $code, $redirectUri, $scope);
    }

    /**
     * Get all the characters on the account.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> the account profile
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function characters(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '');
    }

    /**
     * Get the protected details of one of the account's characters, e.g. its money and where it is.
     *
     * @param AccessToken $token the player's token
     * @param int $realmId the realm's id, from characters()
     * @param int $characterId the character's id, from characters()
     * @param Region $region the region the account is in
     * @return array<mixed> the protected character profile
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function protectedCharacter(
        AccessToken $token,
        int $realmId,
        int $characterId,
        Region $region = Region::Us
    ): array {
        return $this->fetchForUser($token, $region, "/protected-character/$realmId-$characterId");
    }

    /**
     * Get an index of the account's collections.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> links to each collection
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function collections(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '/collections');
    }

    /**
     * Get the housing decor the account has collected.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> the decor collection
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function decor(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '/collections/decor');
    }

    /**
     * Get the heirlooms the account has collected.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> the heirloom collection
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function heirlooms(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '/collections/heirlooms');
    }

    /**
     * Get the mounts the account has collected.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> the mount collection
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function mounts(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '/collections/mounts');
    }

    /**
     * Get the battle pets the account has collected.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> the pet collection
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function pets(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '/collections/pets');
    }

    /**
     * Get the toys the account has collected.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> the toy collection
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function toys(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '/collections/toys');
    }

    /**
     * Get the transmog appearances and sets the account has collected.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @return array<mixed> the transmog collection
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function transmogs(AccessToken $token, Region $region = Region::Us): array
    {
        return $this->fetchForUser($token, $region, '/collections/transmogs');
    }

    /**
     * Get all the characters on the account, using up the authorization code and discarding the player's token.
     *
     * @deprecated since 2.5.0, removed in 3.0: use token() once, then characters() with the token it returns
     *
     * @param string $token the authorization code from the OAuth redirect, not a token
     * @param string $redirectUri the redirect uri used to get the authorization code
     * @param Region $region the region the account is in
     * @return array<mixed> the account profile
     * @throws AuthenticationException if the authorization code or token is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getCharacters(string $token, string $redirectUri, Region $region = Region::Us): array
    {
        return self::characters(self::token($token, $redirectUri, self::DEFAULT_SCOPE, $region), $region);
    }

    /**
     * Make a get request with a player's token. A rejected one isn't retried, since only the player can replace it.
     *
     * @param AccessToken $token the player's token
     * @param Region $region the region the account is in
     * @param string $endpoint what comes after `/profile/user/wow`, e.g. `/collections/pets`
     * @return array<mixed> the decoded response
     * @throws AuthenticationException if the token has expired or is rejected
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    private function fetchForUser(AccessToken $token, Region $region, string $endpoint): array
    {
        $params = $this->withLocale([
            'namespace' => $region->profileNamespace($this->gameVersion),
        ]);

        return $this->apiAdapter->get("/profile/user/wow$endpoint", $params, $token->value(), $region);
    }
}
