<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(CollectedMount::class)]
#[CoversClass(MountCollection::class)]
#[CoversClass(NamedReference::class)]
#[CoversClass(ResponseReader::class)]
class MountCollectionTest extends TestCase
{
    /**
     * Checks that every mount in a real response is read, in order.
     *
     * @return void
     */
    public function testReadsMounts(): void
    {
        $mounts = new MountCollection($this->fixture('character-mounts'))->mounts;

        $this->assertSame([6, 14, 36, 373], array_column($mounts, 'id'));
        $this->assertSame(
            ['Brown Horse', 'Timber Wolf', 'Turquoise Raptor', "Vashj'ir Seahorse"],
            array_column($mounts, 'name')
        );
        $this->assertSame([false, true, true, true], array_column($mounts, 'isUsable'));
        $this->assertSame([false, false, true, false], array_column($mounts, 'isFavorite'));
    }

    /**
     * Checks that names are in English when a real response has every translation, and raw() keeps them all.
     *
     * @return void
     */
    public function testReadsEnglishFromEveryLocale(): void
    {
        $response = $this->fixture('character-mounts-every-locale');
        $collection = new MountCollection($response);

        $this->assertSame(['Brown Horse', 'Timber Wolf'], array_column($collection->mounts, 'name'));
        $this->assertSame($response, $collection->raw());
    }

    /**
     * Checks that an empty or missing list of mounts is an empty collection.
     *
     * @return void
     */
    public function testReadsEmptyCollection(): void
    {
        $this->assertSame([], new MountCollection(['mounts' => []])->mounts);
        $this->assertSame([], new MountCollection([])->mounts);
    }

    /**
     * Checks that a field that isn't as expected throws an exception that names it, and which mount it's in.
     *
     * @param array<string, mixed> $response the response
     * @param string $field the field the exception should name
     * @return void
     */
    #[DataProvider('unexpectedFields')]
    public function testUnexpectedFieldThrows(array $response, string $field): void
    {
        $this->expectException(BlizzardException::class);
        $this->expectExceptionMessage("\"$field\"");

        new MountCollection($response);
    }

    /**
     * Get responses with a field that's missing or has the wrong type.
     *
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function unexpectedFields(): array
    {
        $horse = ['mount' => ['id' => 6, 'name' => 'Brown Horse'], 'is_useable' => true];

        return [
            'list as a string' => [['mounts' => 'none'], 'mounts'],
            'object instead of a list' => [['mounts' => ['id' => 6]], 'mounts'],
            'mount as a number' => [['mounts' => [$horse, 6]], 'mounts.1'],
            'missing name' => [['mounts' => [$horse, ['mount' => ['id' => 6]]]], 'mounts.1.mount.name'],
            'missing bool' => [['mounts' => [['mount' => $horse['mount']]]], 'mounts.0.is_useable'],
            'optional bool as a string' => [
                ['mounts' => [[...$horse, 'is_favorite' => 'true']]],
                'mounts.0.is_favorite',
            ],
        ];
    }

    /**
     * Load a saved api response.
     *
     * @param string $name the file's name in tests/fixtures, without its extension
     * @return array<mixed>
     */
    private function fixture(string $name): array
    {
        $json = file_get_contents(dirname(__DIR__, 3) . "/fixtures/$name.json");
        $this->assertIsString($json);
        $response = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        $this->assertIsArray($response);

        return $response;
    }
}
