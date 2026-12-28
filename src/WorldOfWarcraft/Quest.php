<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Quest endpoints: quests, their categories, areas and types, and a character's quests.
 */
class Quest extends WorldOfWarcraft
{
    /**
     * Get links to the lists of quest categories, areas and types. The api has no list of every quest.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the links
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function index(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/quest/index', $params);
    }

    /**
     * Get one quest, with its requirements and rewards.
     *
     * @param int $id the quest's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the quest
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/quest/$id", $params);
    }

    /**
     * List every quest category, such as a holiday or a class.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the quest categories
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function categoryIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/quest/category/index', $params);
    }

    /**
     * Get one quest category, with its quests.
     *
     * @param int $id the quest category's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the quest category
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function category(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/quest/category/$id", $params);
    }

    /**
     * List every quest area, such as a zone or a dungeon.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the quest areas
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function areaIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/quest/area/index', $params);
    }

    /**
     * Get one quest area, with its quests.
     *
     * @param int $id the quest area's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the quest area
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function area(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/quest/area/$id", $params);
    }

    /**
     * List every quest type, such as group quests.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the quest types
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function typeIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/quest/type/index', $params);
    }

    /**
     * Get one quest type, with its quests.
     *
     * @param int $id the quest type's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the quest type
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function type(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/quest/type/$id", $params);
    }

    /**
     * Get the quests a character has in progress.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the quests in progress
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function forCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/quests'), $params);
    }

    /**
     * Get the quests a character has completed.
     *
     * @param string $character the character's name, in any case, or `{name}-{surname}` for WoW Forever
     * @param string $realm the realm's slug, ignored for WoW Forever, which has no realms
     * @param Region $region the region the realm is in
     * @return array<mixed> the completed quests
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function completedForCharacter(string $character, string $realm, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->profileNamespace($this->gameVersion),
        ];

        return $this->fetch($region, $this->characterPath($realm, $character, '/quests/completed'), $params);
    }
}
