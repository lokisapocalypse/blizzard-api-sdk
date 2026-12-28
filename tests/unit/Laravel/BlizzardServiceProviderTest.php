<?php

declare(strict_types=1);

namespace Fusani\Blizzard\Laravel;

use Fusani\Blizzard\GameVersion;
use Fusani\Blizzard\Locale;
use Fusani\Blizzard\ResponseCache;
use Fusani\Blizzard\ServiceFactory;
use GuzzleHttp\Client;
use Illuminate\Cache\CacheServiceProvider;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

#[CoversClass(BlizzardServiceProvider::class)]
class BlizzardServiceProviderTest extends TestCase
{
    /** @var array<string, string> the least an app has to configure */
    private const CREDENTIALS = ['client_id' => 'my-id', 'client_secret' => 'my-secret'];

    /**
     * Forgets the app a test made, which Laravel keeps in static properties.
     *
     * @return void
     */
    protected function tearDown(): void
    {
        Application::setInstance(null);
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);

        parent::tearDown();
    }

    /**
     * Checks that composer.json tells Laravel about the provider, so an app doesn't have to register it.
     *
     * @return void
     */
    public function testIsDiscoveredByLaravel(): void
    {
        $composer = json_decode((string) file_get_contents(__DIR__ . '/../../../composer.json'), true);

        $this->assertIsArray($composer);
        $this->assertSame(['laravel' => ['providers' => [BlizzardServiceProvider::class]]], $composer['extra']);
    }

    /**
     * Checks that a class can type-hint the factory, and always gets the same one with the app's credentials.
     *
     * @return void
     */
    public function testInjectsOneConfiguredFactory(): void
    {
        $app = $this->createApp(self::CREDENTIALS);
        $injected = $app->call(static fn (ServiceFactory $factory): ServiceFactory => $factory);

        $this->assertInstanceOf(ServiceFactory::class, $injected);
        $this->assertSame($injected, $app->make(ServiceFactory::class));

        $tokens = $this->property($injected, 'tokens');
        $this->assertSame('my-id', $this->property($tokens, 'clientId'));
        $this->assertSame('my-secret', $this->property($tokens, 'clientSecret'));
    }

    /**
     * Checks that with only credentials, the factory has the same defaults as one built by hand.
     *
     * @return void
     */
    public function testUsesTheFactorysDefaults(): void
    {
        $this->assertFactoryHasDefaults($this->createFactory(self::CREDENTIALS));
    }

    /**
     * Checks that options left empty, as `BLIZZARD_LOCALE=` is in a .env file, use the defaults.
     *
     * @return void
     */
    public function testTreatsEmptyOptionsAsNotSet(): void
    {
        $names = [
            'locale', 'game_version', 'timeout', 'connect_timeout', 'max_retries', 'cache_store', 'cache_responses',
            'static_ttl', 'dynamic_ttl',
        ];

        $this->assertFactoryHasDefaults($this->createFactory(self::CREDENTIALS + array_fill_keys($names, '')));
    }

    /**
     * Checks that every option reaches the factory, given as strings the way a .env file has them.
     *
     * @return void
     */
    public function testPassesOptionsToTheFactory(): void
    {
        $factory = $this->createFactory(self::CREDENTIALS + [
            'locale' => 'de_DE',
            'game_version' => 'classic-era',
            'timeout' => '2.5',
            'connect_timeout' => '1',
            'max_retries' => '3',
            'cache_responses' => '1',
            'static_ttl' => '60',
            'dynamic_ttl' => '0',
        ]);

        $this->assertSame(Locale::DeDe, $this->property($factory, 'locale'));
        $this->assertSame(GameVersion::ClassicEra, $this->property($factory, 'gameVersion'));
        $this->assertSame([2.5, 1.0], $this->timeouts($factory));
        $this->assertSame(3, $this->maxRetries($factory));

        $responseCache = $this->property($factory, 'responseCache');
        $this->assertInstanceOf(ResponseCache::class, $responseCache);
        $this->assertSame(60, $this->property($responseCache, 'staticTtl'));
        $this->assertSame(0, $this->property($responseCache, 'dynamicTtl'));
    }

    /**
     * Checks that tokens and responses are kept in Laravel's default cache store.
     *
     * @return void
     */
    public function testCachesInTheDefaultStore(): void
    {
        $app = $this->createApp(self::CREDENTIALS + ['cache_responses' => true]);
        $factory = $app->make(ServiceFactory::class);
        $store = $app->make(CacheFactory::class)->store('array');

        $this->assertSame($store, $this->property($this->property($factory, 'tokens'), 'cache'));
        $this->assertSame($store, $this->property($this->property($factory, 'responseCache'), 'cache'));
    }

    /**
     * Checks that the app can choose another cache store.
     *
     * @return void
     */
    public function testCachesInTheConfiguredStore(): void
    {
        $app = $this->createApp(self::CREDENTIALS + ['cache_store' => 'other']);
        $factory = $app->make(ServiceFactory::class);
        $cache = $app->make(CacheFactory::class);

        $this->assertSame($cache->store('other'), $this->property($this->property($factory, 'tokens'), 'cache'));
        $this->assertNotSame($cache->store('array'), $cache->store('other'));
    }

    /**
     * Lists options that aren't valid, with part of the message each should give.
     *
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidOptionProvider(): array
    {
        return [
            'no client id' => [['client_id' => null], 'Set BLIZZARD_CLIENT_ID in your .env file.'],
            'empty client id' => [['client_id' => ''], 'Set BLIZZARD_CLIENT_ID in your .env file.'],
            'no client secret' => [['client_secret' => null], 'Set BLIZZARD_CLIENT_SECRET in your .env file.'],
            'unsupported locale' => [['locale' => 'en-US'], '"en-US" is not a supported locale.'],
            'locale not a string' => [['locale' => true], 'blizzard.locale config must be a string.'],
            'unknown game version' => [['game_version' => 'tbc'], 'blizzard.game_version config is "tbc"'],
            'timeout not a number' => [['timeout' => '10s'], 'blizzard.timeout config must be a number.'],
            'retries not whole' => [['max_retries' => '1.5'], 'blizzard.max_retries config must be a whole number.'],
            'caching not on or off' => [
                ['cache_responses' => 'maybe'],
                'blizzard.cache_responses config must be true or false.',
            ],
        ];
    }

    /**
     * Checks that an option that isn't valid throws an error that names it, but only once the factory is used.
     *
     * @param array<string, mixed> $options the options to add to the credentials
     * @param string $message part of the message the error should have
     * @return void
     */
    #[DataProvider('invalidOptionProvider')]
    public function testRejectsInvalidOptions(array $options, string $message): void
    {
        $app = $this->createApp($options + self::CREDENTIALS);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $app->make(ServiceFactory::class);
    }

    /**
     * Checks that a factory the app binds itself, after the package's provider, is used instead.
     *
     * @return void
     */
    public function testAppCanBindItsOwnFactory(): void
    {
        $app = $this->createApp([]);
        $own = new ServiceFactory('own-id', 'own-secret');
        $app->singleton(ServiceFactory::class, static fn (): ServiceFactory => $own);

        $this->assertSame($own, $app->make(ServiceFactory::class));
    }

    /**
     * Checks that `vendor:publish --tag=blizzard-config` copies the config file into the app's config folder.
     *
     * @return void
     */
    public function testPublishesTheConfigFile(): void
    {
        $app = $this->createApp([]);
        $paths = ServiceProvider::pathsToPublish(BlizzardServiceProvider::class, 'blizzard-config');

        $this->assertSame([$app->configPath('blizzard.php')], array_values($paths));
        $this->assertFileEquals(__DIR__ . '/../../../config/blizzard.php', (string) array_key_first($paths));
    }

    /**
     * Start a Laravel app with the provider and two cache stores, whose default is `array`.
     *
     * @param array<string, mixed> $options the app's blizzard config
     * @return Application
     */
    private function createApp(array $options): Application
    {
        $app = new Application(sys_get_temp_dir());
        $app->instance('config', new ConfigRepository([
            // Set here so that credentials in the environment, for the live tests, don't change the results.
            'blizzard' => $options + ['client_id' => null, 'client_secret' => null],
            'cache' => [
                'default' => 'array',
                'stores' => ['array' => ['driver' => 'array'], 'other' => ['driver' => 'array']],
            ],
        ]));
        $app->register(CacheServiceProvider::class);
        $app->register(BlizzardServiceProvider::class);
        $app->boot();

        return $app;
    }

    /**
     * Get the factory from an app with the given config.
     *
     * @param array<string, mixed> $options the app's blizzard config
     * @return ServiceFactory
     */
    private function createFactory(array $options): ServiceFactory
    {
        return $this->createApp($options)->make(ServiceFactory::class);
    }

    /**
     * Check that a factory has the options it would have if it were built with only credentials.
     *
     * @param ServiceFactory $factory the factory to check
     * @return void
     */
    private function assertFactoryHasDefaults(ServiceFactory $factory): void
    {
        $this->assertNull($this->property($factory, 'locale'));
        $this->assertSame(GameVersion::Retail, $this->property($factory, 'gameVersion'));
        $this->assertNull($this->property($factory, 'responseCache'));
        $this->assertSame([10.0, 5.0], $this->timeouts($factory));
        $this->assertSame(0, $this->maxRetries($factory));
    }

    /**
     * Get the timeouts of the client a factory sends requests with.
     *
     * @param ServiceFactory $factory the factory to look in
     * @return array{mixed, mixed} the total and connection timeouts, in seconds
     */
    private function timeouts(ServiceFactory $factory): array
    {
        $client = $this->property($this->property($factory, 'apiAdapter'), 'client');
        $this->assertInstanceOf(Client::class, $client);
        $config = $this->property($client, 'config');
        $this->assertIsArray($config);

        return [$config['timeout'], $config['connect_timeout']];
    }

    /**
     * Get how many times a factory retries a request.
     *
     * @param ServiceFactory $factory the factory to look in
     * @return mixed
     */
    private function maxRetries(ServiceFactory $factory): mixed
    {
        return $this->property($this->property($this->property($factory, 'apiAdapter'), 'retryPolicy'), 'maxRetries');
    }

    /**
     * Read a protected or private property.
     *
     * @param mixed $object the object that has it
     * @param string $name the property's name
     * @return mixed
     */
    private function property(mixed $object, string $name): mixed
    {
        $this->assertIsObject($object);

        return new ReflectionProperty($object, $name)->getValue($object);
    }
}
