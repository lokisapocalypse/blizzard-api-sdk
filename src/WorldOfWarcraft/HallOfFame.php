<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Exception\AuthenticationException;
use Fusani\Blizzard\Exception\BlizzardException;
use Fusani\Blizzard\Exception\NotFoundException;
use Fusani\Blizzard\Region;

/**
 * Raid hall of fame endpoint: the first guilds to finish a raid on Mythic difficulty.
 */
class HallOfFame extends WorldOfWarcraft
{
    /**
     * Get the first guilds in one faction to finish a raid on Mythic difficulty.
     *
     * @param string $raid the raid's slug, in any case, e.g. `castle-nathria`
     * @param string $faction the faction, in any case: `alliance` or `horde`
     * @param Region $region the region to get the data from
     * @return array<mixed> the hall of fame, with the guilds in `entries`
     * @throws AuthenticationException if the request is still unauthorized with a new token
     * @throws NotFoundException if the api responds with 404, e.g. for a raid without a hall of fame
     * @throws BlizzardException if the request fails for any other reason
     */
    public function get(string $raid, string $faction, Region $region = Region::Us): array
    {
        $params = [
            'namespace' => $region->dynamicNamespace($this->gameVersion),
        ];

        $path = '/data/wow/leaderboard/hall-of-fame/' . $this->pathSegment($raid) . '/' . $this->pathSegment($faction);

        return $this->fetch($region, $path, $params);
    }
}
