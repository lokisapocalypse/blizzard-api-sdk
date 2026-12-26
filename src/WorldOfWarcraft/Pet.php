<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Battle pet endpoints: game data for pets and their abilities, and a character's pets.
 */
class Pet extends WorldOfWarcraft
{
    /**
     * List every battle pet.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the pets
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/pet/index', $params);
    }

    /**
     * Get one battle pet, with its type, abilities and where it comes from.
     *
     * @param int $id the pet's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the pet
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pet/$id", $params);
    }

    /**
     * Get a battle pet's icon.
     *
     * @param int $id the pet's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the pet's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function media(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/pet/$id", $params);
    }

    /**
     * List every battle pet ability.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the abilities
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function abilityIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/pet-ability/index', $params);
    }

    /**
     * Get one battle pet ability.
     *
     * @param int $id the ability's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the ability
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function ability(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/pet-ability/$id", $params);
    }

    /**
     * Get a battle pet ability's icon.
     *
     * @param int $id the ability's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the ability's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function abilityMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/pet-ability/$id", $params);
    }

    /**
     * Get all the pets that a character has.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region
     * @return array<mixed> the pet collection
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/collections/pets'), $params);
    }

    /**
     * Old name of forCharacter().
     *
     * @deprecated since 2.4.0, removed in 3.0: use forCharacter() instead
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region
     * @return array<mixed> the pet collection
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function getForCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        return self::forCharacter($character, $realm, $region);
    }
}
