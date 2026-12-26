<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

/**
 * A version of World of Warcraft. They share one api, and the namespace a request uses decides which one answers.
 */
enum GameVersion: string
{
    /** The current expansion. */
    case Retail = 'retail';

    /** Classic realms that move on through the expansions. */
    case Classic = 'classic';

    /** The 20th anniversary realms, which move through the expansions separately from Classic. */
    case ClassicAnniversary = 'classic-anniversary';

    /** Realms that stay on the original game, including Season of Discovery and Hardcore. */
    case ClassicEra = 'classic-era';

    /** World of Warcraft: Forever, whose characters have a surname instead of a realm. */
    case Forever = 'forever';

    /**
     * Get what goes between a namespace's kind and its region, e.g. `classicann-` in `profile-classicann-us`.
     *
     * @return string the prefix with its trailing dash, or an empty string for retail
     */
    public function namespacePrefix(): string
    {
        return match ($this) {
            self::Retail => '',
            self::Classic => 'classic-',
            self::ClassicAnniversary => 'classicann-',
            self::ClassicEra => 'classic1x-',
            self::Forever => 'forever-',
        };
    }

    /**
     * Say whether characters are on realms. Without realms, a character's name is unique in its region.
     *
     * @return bool
     */
    public function hasRealms(): bool
    {
        return $this !== self::Forever;
    }
}
