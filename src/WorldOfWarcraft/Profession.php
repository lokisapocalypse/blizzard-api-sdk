<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Profession endpoints: professions, their skill tiers and recipes, and a character's professions.
 */
class Profession extends WorldOfWarcraft
{
    /**
     * List every profession, such as blacksmithing.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the professions
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/profession/index', $params);
    }

    /**
     * Get one profession, with its skill tiers.
     *
     * @param int $id the profession's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the profession, with its tiers in `skill_tiers` if it has any
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/profession/$id", $params);
    }

    /**
     * Get a profession's icon.
     *
     * @param int $id the profession's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the profession's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function media(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/profession/$id", $params);
    }

    /**
     * Get one of a profession's skill tiers, such as Legion Blacksmithing, with its recipes.
     *
     * @param int $professionId the profession's id
     * @param int $id the skill tier's id, from the profession
     * @param Region $region the region to get the data from
     * @return array<mixed> the skill tier, with its recipes grouped in `categories`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function skillTier(int $professionId, int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/profession/$professionId/skill-tier/$id", $params);
    }

    /**
     * Get one recipe, with its reagents and, for some recipes, the item it makes.
     *
     * @param int $id the recipe's id, from a skill tier
     * @param Region $region the region to get the data from
     * @return array<mixed> the recipe
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function recipe(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/recipe/$id", $params);
    }

    /**
     * Get a recipe's icon.
     *
     * @param int $id the recipe's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the recipe's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function recipeMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/recipe/$id", $params);
    }

    /**
     * Get a character's professions, with their skill and known recipes.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the primary and secondary professions
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/professions'), $params);
    }
}
