<?php

declare(strict_types=1);

namespace Fusani\Blizzard\Laravel;

use Fusani\Blizzard\Adapter\GuzzleAdapter;
use Fusani\Blizzard\GameVersion;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\ResponseCache;
use Fusani\Blizzard\ServiceFactory;
use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

/**
 * Registers a ServiceFactory in a Laravel app, built from its config and cache. Laravel finds this class by itself.
 */
class BlizzardServiceProvider extends ServiceProvider
{
    /** @var string the package's own config file, which the app's is merged over */
    private const CONFIG_PATH = __DIR__ . '/../../config/blizzard.php';

    /**
     * Register the factory as a singleton. It's built when it's first used, so an app without credentials still boots.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(self::CONFIG_PATH, 'blizzard');

        $this->app->singleton(ServiceFactory::class, $this->createFactory(...));
    }

    /**
     * Let the app publish the config file.
     *
     * @return void
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([self::CONFIG_PATH => $this->app->configPath('blizzard.php')], 'blizzard-config');
        }
    }

    /**
     * Build the factory from the app's config.
     *
     * @param Container $app the app the factory is for
     * @return ServiceFactory
     * @throws InvalidArgumentException if the credentials are missing, or an option isn't valid
     */
    private function createFactory(Container $app): ServiceFactory
    {
        $config = $app->make(ConfigRepository::class);
        $locale = $this->stringOption($config, 'locale');
        $cache = $app->make(CacheFactory::class)->store($this->stringOption($config, 'cache_store'));

        $responseCache = $this->booleanOption($config, 'cache_responses') ? new ResponseCache(
            $cache,
            $this->integerOption($config, 'static_ttl', ResponseCache::DEFAULT_STATIC_TTL),
            $this->integerOption($config, 'dynamic_ttl', ResponseCache::DEFAULT_DYNAMIC_TTL)
        ) : null;

        return new ServiceFactory(
            $this->credential($config, 'client_id'),
            $this->credential($config, 'client_secret'),
            $cache,
            $locale === null ? null : Locale::fromString($locale),
            $this->floatOption($config, 'timeout', GuzzleAdapter::DEFAULT_TIMEOUT),
            $this->floatOption($config, 'connect_timeout', GuzzleAdapter::DEFAULT_CONNECT_TIMEOUT),
            maxRetries: $this->integerOption($config, 'max_retries', 0),
            gameVersion: $this->gameVersion($config),
            responseCache: $responseCache
        );
    }

    /**
     * Get the client ID or secret, which are required.
     *
     * @param ConfigRepository $config the app's config
     * @param string $name the option's name
     * @return string
     * @throws InvalidArgumentException if it's missing
     */
    private function credential(ConfigRepository $config, string $name): string
    {
        return $this->stringOption($config, $name) ?? throw new InvalidArgumentException(sprintf(
            'The blizzard.%s config is missing. Set BLIZZARD_%s in your .env file.',
            $name,
            strtoupper($name)
        ));
    }

    /**
     * Get the version of the game to get data for.
     *
     * @param ConfigRepository $config the app's config
     * @return GameVersion
     * @throws InvalidArgumentException if there's no such version
     */
    private function gameVersion(ConfigRepository $config): GameVersion
    {
        $version = $this->stringOption($config, 'game_version') ?? GameVersion::Retail->value;

        return GameVersion::tryFrom($version) ?? throw new InvalidArgumentException(sprintf(
            'The blizzard.game_version config is "%s", which is not a game version. Use one of: %s.',
            $version,
            implode(', ', array_column(GameVersion::cases(), 'value'))
        ));
    }

    /**
     * Get an option that's a string.
     *
     * @param ConfigRepository $config the app's config
     * @param string $name the option's name
     * @return string|null null if it isn't set, or is empty, as `BLIZZARD_LOCALE=` is in a .env file
     * @throws InvalidArgumentException if it isn't a string
     */
    private function stringOption(ConfigRepository $config, string $name): ?string
    {
        $value = $this->option($config, $name);

        if ($value !== null && !is_string($value)) {
            throw new InvalidArgumentException(sprintf('The blizzard.%s config must be a string.', $name));
        }

        return $value;
    }

    /**
     * Get an option that's a whole number. One from a .env file is a string.
     *
     * @param ConfigRepository $config the app's config
     * @param string $name the option's name
     * @param int $default what to use if it isn't set
     * @return int
     * @throws InvalidArgumentException if it isn't a whole number
     */
    private function integerOption(ConfigRepository $config, string $name, int $default): int
    {
        $value = filter_var($this->option($config, $name) ?? $default, FILTER_VALIDATE_INT);

        if ($value === false) {
            throw new InvalidArgumentException(sprintf('The blizzard.%s config must be a whole number.', $name));
        }

        return $value;
    }

    /**
     * Get an option that's a number. One from a .env file is a string.
     *
     * @param ConfigRepository $config the app's config
     * @param string $name the option's name
     * @param float $default what to use if it isn't set
     * @return float
     * @throws InvalidArgumentException if it isn't a number
     */
    private function floatOption(ConfigRepository $config, string $name, float $default): float
    {
        $value = filter_var($this->option($config, $name) ?? $default, FILTER_VALIDATE_FLOAT);

        if ($value === false) {
            throw new InvalidArgumentException(sprintf('The blizzard.%s config must be a number.', $name));
        }

        return $value;
    }

    /**
     * Get an option that's on or off. One from a .env file can be a string, such as `1` or `on`.
     *
     * @param ConfigRepository $config the app's config
     * @param string $name the option's name
     * @return bool false if it isn't set
     * @throws InvalidArgumentException if it's neither on nor off
     */
    private function booleanOption(ConfigRepository $config, string $name): bool
    {
        $value = filter_var($this->option($config, $name) ?? false, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);

        if ($value === null) {
            throw new InvalidArgumentException(sprintf('The blizzard.%s config must be true or false.', $name));
        }

        return $value;
    }

    /**
     * Get an option as it is in the config.
     *
     * @param ConfigRepository $config the app's config
     * @param string $name the option's name
     * @return mixed null if it isn't set, or is an empty string
     */
    private function option(ConfigRepository $config, string $name): mixed
    {
        $value = $config->get('blizzard.' . $name);

        return $value === '' ? null : $value;
    }
}
