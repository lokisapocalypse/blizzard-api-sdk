<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(NamedReference::class)]
#[CoversClass(NamedType::class)]
#[CoversClass(RealmDetails::class)]
#[CoversClass(ResponseReader::class)]
class RealmDetailsTest extends TestCase
{
    /**
     * Checks that every property is read from a real retail response.
     *
     * @return void
     */
    public function testReadsRealm(): void
    {
        $realm = new RealmDetails($this->fixture('realm'));

        $this->assertSame(1566, $realm->id);
        $this->assertSame('Area 52', $realm->name);
        $this->assertSame('area-52', $realm->slug);
        $this->assertSame('NORMAL', $realm->type->type);
        $this->assertSame('Normal', $realm->type->name);
        $this->assertSame(1, $realm->region->id);
        $this->assertSame('North America', $realm->region->name);
        $this->assertSame(3676, $realm->connectedRealmId);
        $this->assertSame('United States', $realm->category);
        $this->assertSame('enUS', $realm->locale);
        $this->assertSame('America/New_York', $realm->timezone);
        $this->assertFalse($realm->isTournament);
    }

    /**
     * Checks that names are in English when a real Classic Era response has every translation, and raw() keeps them all.
     *
     * @return void
     */
    public function testReadsEnglishFromEveryLocale(): void
    {
        $response = $this->fixture('realm-every-locale');
        $realm = new RealmDetails($response);

        $this->assertSame('Whitemane', $realm->name);
        $this->assertSame('PVP', $realm->type->type);
        $this->assertSame('PvP', $realm->type->name);
        $this->assertSame('Classic Era', $realm->category);
        $this->assertSame(5066, $realm->connectedRealmId);
        $this->assertSame($response, $realm->raw());
    }

    /**
     * Checks that the connected realm's ID is read whether or not anything follows it in the link.
     *
     * @param string $href the link
     * @return void
     */
    #[DataProvider('connectedRealmLinks')]
    public function testReadsConnectedRealmId(string $href): void
    {
        $response = array_replace($this->fixture('realm'), ['connected_realm' => ['href' => $href]]);

        $this->assertSame(11, new RealmDetails($response)->connectedRealmId);
    }

    /**
     * Get links to connected realm 11.
     *
     * @return array<string, array{string}>
     */
    public static function connectedRealmLinks(): array
    {
        return [
            'with a query' => ['https://us.api.blizzard.com/data/wow/connected-realm/11?namespace=dynamic-us'],
            'without a query' => ['https://us.api.blizzard.com/data/wow/connected-realm/11'],
            'with a trailing slash' => ['https://us.api.blizzard.com/data/wow/connected-realm/11/'],
        ];
    }

    /**
     * Checks that a field that isn't as expected throws an exception that names it.
     *
     * @param array<string, mixed> $changes the fields to change in a real response
     * @param string $field the field the exception should name
     * @return void
     */
    #[DataProvider('unexpectedFields')]
    public function testUnexpectedFieldThrows(array $changes, string $field): void
    {
        $this->expectException(BlizzardException::class);
        $this->expectExceptionMessage("\"$field\"");

        new RealmDetails(array_replace($this->fixture('realm'), $changes));
    }

    /**
     * Get responses with a field that's missing or has the wrong type.
     *
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function unexpectedFields(): array
    {
        return [
            'missing bool' => [['is_tournament' => null], 'is_tournament'],
            'bool as a number' => [['is_tournament' => 0], 'is_tournament'],
            'missing link' => [['connected_realm' => []], 'connected_realm.href'],
            'link to something else' => [
                ['connected_realm' => ['href' => 'https://us.api.blizzard.com/data/wow/realm/11']],
                'connected_realm.href',
            ],
            'link without a number' => [
                ['connected_realm' => ['href' => 'https://us.api.blizzard.com/data/wow/connected-realm/11a']],
                'connected_realm.href',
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
