<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(GameVersion::class)]
#[CoversClass(Region::class)]
class GameVersionTest extends TestCase
{
    /**
     * Lists each version with its namespaces in the EU.
     *
     * @return array<string, array{GameVersion, string, string, string}>
     */
    public static function namespaceProvider(): array
    {
        return [
            'retail' => [GameVersion::Retail, 'profile-eu', 'static-eu', 'dynamic-eu'],
            'classic' => [GameVersion::Classic, 'profile-classic-eu', 'static-classic-eu', 'dynamic-classic-eu'],
            'classic anniversary' => [
                GameVersion::ClassicAnniversary,
                'profile-classicann-eu',
                'static-classicann-eu',
                'dynamic-classicann-eu',
            ],
            'classic era' => [
                GameVersion::ClassicEra,
                'profile-classic1x-eu',
                'static-classic1x-eu',
                'dynamic-classic1x-eu',
            ],
            'forever' => [GameVersion::Forever, 'profile-forever-eu', 'static-forever-eu', 'dynamic-forever-eu'],
        ];
    }

    /**
     * Checks that each version has its own namespaces.
     *
     * @param GameVersion $version the version to check
     * @param string $profile the profile namespace it should give
     * @param string $static the static namespace it should give
     * @param string $dynamic the dynamic namespace it should give
     * @return void
     */
    #[DataProvider('namespaceProvider')]
    public function testNamespaces(GameVersion $version, string $profile, string $static, string $dynamic): void
    {
        $this->assertSame($profile, Region::Eu->profileNamespace($version));
        $this->assertSame($static, Region::Eu->staticNamespace($version));
        $this->assertSame($dynamic, Region::Eu->dynamicNamespace($version));
    }

    /**
     * Checks that WoW Forever is the only version without realms.
     *
     * @return void
     */
    public function testOnlyForeverHasNoRealms(): void
    {
        $withoutRealms = array_filter(
            GameVersion::cases(),
            static fn (GameVersion $version): bool => !$version->hasRealms()
        );

        $this->assertSame([GameVersion::Forever], array_values($withoutRealms));
    }
}
