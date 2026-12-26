<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

/**
 * A Battle.net region, which decides the api and OAuth hosts and the namespaces a request uses.
 */
enum Region: string
{
    case Us = 'us';
    case Eu = 'eu';
    case Kr = 'kr';
    case Tw = 'tw';
    case Cn = 'cn';

    /**
     * Get the base url of the game data and profile apis.
     *
     * @return string
     */
    public function apiHost(): string
    {
        return match ($this) {
            self::Cn => 'https://gateway.battlenet.com.cn',
            default => "https://{$this->value}.api.blizzard.com",
        };
    }

    /**
     * Get the base url of the OAuth server that issues tokens for this region.
     *
     * @return string
     */
    public function oauthHost(): string
    {
        return match ($this) {
            self::Cn => 'https://oauth.battlenet.com.cn',
            default => 'https://oauth.battle.net',
        };
    }

    /**
     * Get the namespace for character and account profiles.
     *
     * @param GameVersion $version the version of the game the data is for
     * @return string
     */
    public function profileNamespace(GameVersion $version = GameVersion::Retail): string
    {
        return "profile-{$version->namespacePrefix()}{$this->value}";
    }

    /**
     * Get the namespace for game data that changes only with patches, e.g. factions, tiers and items.
     *
     * @param GameVersion $version the version of the game the data is for
     * @return string
     */
    public function staticNamespace(GameVersion $version = GameVersion::Retail): string
    {
        return "static-{$version->namespacePrefix()}{$this->value}";
    }

    /**
     * Get the namespace for game data that changes between patches, e.g. realms.
     *
     * @param GameVersion $version the version of the game the data is for
     * @return string
     */
    public function dynamicNamespace(GameVersion $version = GameVersion::Retail): string
    {
        return "dynamic-{$version->namespacePrefix()}{$this->value}";
    }
}
