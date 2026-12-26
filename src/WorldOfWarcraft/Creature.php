<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Creature endpoints: creatures and how they look, and their families and types.
 */
class Creature extends WorldOfWarcraft
{
    /**
     * Get one creature, with its type, family and displays.
     *
     * @param int $id the creature's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the creature
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/creature/$id", $params);
    }

    /**
     * Get the image of a creature display, which is how a creature or mount looks.
     *
     * @param int $id the creature display's id, from the creature or mount
     * @param Region $region the region to get the data from
     * @return array<mixed> the creature display's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function displayMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/creature-display/$id", $params);
    }

    /**
     * List every creature family, such as wolves.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the creature families
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function familyIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/creature-family/index', $params);
    }

    /**
     * Get one creature family.
     *
     * @param int $id the creature family's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the creature family
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function family(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/creature-family/$id", $params);
    }

    /**
     * Get a creature family's icon.
     *
     * @param int $id the creature family's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the creature family's media
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function familyMedia(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/media/creature-family/$id", $params);
    }

    /**
     * List every creature type, such as beasts.
     *
     * @param Region $region the region to get the data from
     * @return array<mixed> the creature types
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function typeIndex(Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, '/data/wow/creature-type/index', $params);
    }

    /**
     * Get one creature type.
     *
     * @param int $id the creature type's id
     * @param Region $region the region to get the data from
     * @return array<mixed> the creature type
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404
     * @throws BlizzardException if the request fails for any other reason
     */
    public function type(int $id, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->staticNamespace($this->gameVersion),
        ];

        return $this->fetch($region, "/data/wow/creature-type/$id", $params);
    }
}
