<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Adapter\Adapter;
use Fusani\Blizzard\OAuth\TokenProvider;
use Fusani\Blizzard\Region;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Checks that the method names from before 2.4.0 still work. Delete this with the old names in 3.0.
 */
#[CoversClass(CharacterMedia::class)]
#[CoversClass(Faction::class)]
#[CoversClass(Item::class)]
#[CoversClass(Mount::class)]
#[CoversClass(MythicPlus::class)]
#[CoversClass(Pet::class)]
#[CoversClass(Realm::class)]
#[CoversClass(Reputation::class)]
class DeprecatedMethodsTest extends ServiceTestCase
{
    /**
     * Checks that an old name sends the same request as before, to the given region.
     *
     * @param class-string<WorldOfWarcraft> $class the service
     * @param string $method the old method name
     * @param list<int|string> $arguments the arguments before the region
     * @param string $path the path the request should go to
     * @param string $namespace the namespace the request should use, without its region
     * @return void
     */
    #[DataProvider('oldNames')]
    public function testOldNameStillWorks(
        string $class,
        string $method,
        array $arguments,
        string $path,
        string $namespace
    ): void {
        $service = $this->serviceExpecting($class, $path, ['namespace' => "$namespace-kr"], Region::Kr, ['a' => 1]);
        $call = [$service, $method];

        $this->assertIsCallable($call);
        $this->assertSame(['a' => 1], $call(...[...$arguments, Region::Kr]));
    }

    /**
     * Checks that an old name still defaults to the US when no region is given.
     *
     * @param class-string<WorldOfWarcraft> $class the service
     * @param string $method the old method name
     * @param list<int|string> $arguments the arguments before the region
     * @param string $path the path the request should go to
     * @param string $namespace the namespace the request should use, without its region
     * @return void
     */
    #[DataProvider('oldNames')]
    public function testOldNameDefaultsToUs(
        string $class,
        string $method,
        array $arguments,
        string $path,
        string $namespace
    ): void {
        $service = $this->serviceExpecting($class, $path, ['namespace' => "$namespace-us"], Region::Us, ['a' => 1]);
        $call = [$service, $method];

        $this->assertIsCallable($call);
        $this->assertSame(['a' => 1], $call(...$arguments));
    }

    /**
     * Checks that a subclass whose own get() calls the old name doesn't loop forever.
     *
     * @return void
     */
    public function testOldNameIgnoresSubclassMethodWithNewName(): void
    {
        $subclass = new class (
            $this->createStub(Adapter::class),
            $this->createStub(TokenProvider::class)
        ) extends Item {
            /** @var int how many times get() was called */
            public int $calls = 0;

            /**
             * Gets an item through the old name, as a subclass written before 2.4.0 could.
             *
             * @param int $id the item id
             * @param Region $region the region
             * @return array<mixed> the item
             */
            public function get(int $id, Region $region = Region::Us): array
            {
                if (++$this->calls > 1) {
                    throw new LogicException('getById() called the subclass again.');
                }

                return parent::getById($id, $region);
            }
        };

        $subclass->get(5);

        $this->assertSame(1, $subclass->calls);
    }

    /**
     * Lists every old name, with its arguments and the request it should send.
     *
     * @return array<string, array{class-string<WorldOfWarcraft>, string, list<int|string>, string, string}>
     */
    public static function oldNames(): array
    {
        return [
            'CharacterMedia::getMedia' => [
                CharacterMedia::class,
                'getMedia',
                ['character', 'realm'],
                '/profile/wow/character/realm/character/character-media',
                'profile',
            ],
            'Faction::allFactions' => [
                Faction::class,
                'allFactions',
                [],
                '/data/wow/reputation-faction/index',
                'static',
            ],
            'Faction::getFaction' => [
                Faction::class,
                'getFaction',
                [5],
                '/data/wow/reputation-faction/5',
                'static',
            ],
            'Item::getById' => [
                Item::class,
                'getById',
                [5],
                '/data/wow/item/5',
                'static',
            ],
            'Item::getIcon' => [
                Item::class,
                'getIcon',
                [5],
                '/data/wow/media/item/5',
                'static',
            ],
            'Mount::getMountsForCharacter' => [
                Mount::class,
                'getMountsForCharacter',
                ['character', 'realm'],
                '/profile/wow/character/realm/character/collections/mounts',
                'profile',
            ],
            'MythicPlus::getProfileForCharacter' => [
                MythicPlus::class,
                'getProfileForCharacter',
                ['character', 'realm'],
                '/profile/wow/character/realm/character/mythic-keystone-profile',
                'profile',
            ],
            'Pet::getForCharacter' => [
                Pet::class,
                'getForCharacter',
                ['character', 'realm'],
                '/profile/wow/character/realm/character/collections/pets',
                'profile',
            ],
            'Realm::getAllRealmsByRegion' => [
                Realm::class,
                'getAllRealmsByRegion',
                [],
                '/data/wow/realm/index',
                'dynamic',
            ],
            'Reputation::allReputationTiers' => [
                Reputation::class,
                'allReputationTiers',
                [],
                '/data/wow/reputation-tiers/index',
                'static',
            ],
            'Reputation::getForCharacter' => [
                Reputation::class,
                'getForCharacter',
                ['character', 'realm'],
                '/profile/wow/character/realm/character/reputations',
                'profile',
            ],
            'Reputation::getReputationTier' => [
                Reputation::class,
                'getReputationTier',
                [5],
                '/data/wow/reputation-tiers/5',
                'static',
            ],
        ];
    }
}
