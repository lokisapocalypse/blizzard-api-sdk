<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Reputation endpoints.
 */
class Reputation extends WorldOfWarcraft
{
    /**
     * Get all reputation tiers.
     *
     * @param Region $region the region
     * @return array<mixed> the reputation tiers index
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function tierIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/reputation-tiers/index', $params);
    }

    /**
     * Get the reputation for a given character.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region
     * @return array<mixed> the character's reputations
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/reputations'), $params);
    }

    /**
     * Get a reputation tier.
     *
     * @param int $id the reputation tier id
     * @param Region $region the region
     * @return array<mixed> the reputation tier
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function tier(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/reputation-tiers/$id", $params);
    }

    /**
     * Old name of tierIndex().
     *
     * @deprecated since 2.4.0, removed in 3.0: use tierIndex() instead
     *
     * @param Region $region the region
     * @return array<mixed> the reputation tiers index
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function allReputationTiers(Region $region = Region::Us): array
    {
        return self::tierIndex($region);
    }

    /**
     * Old name of forCharacter().
     *
     * @deprecated since 2.4.0, removed in 3.0: use forCharacter() instead
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region
     * @return array<mixed> the character's reputations
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getForCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        return self::forCharacter($character, $realm, $region);
    }

    /**
     * Old name of tier().
     *
     * @deprecated since 2.4.0, removed in 3.0: use tier() instead
     *
     * @param int $id the reputation tier id
     * @param Region $region the region
     * @return array<mixed> the reputation tier
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getReputationTier(int $id, Region $region = Region::Us): array
    {
        return self::tier($id, $region);
    }
}
