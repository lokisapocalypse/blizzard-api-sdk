<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft;

use Fusani\Blizzard\Locale;
use Fusani\Blizzard\Region;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Mount::class)]
class MountTest extends ServiceTestCase
{
    /**
     * Checks that the mount index request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testIndex(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/index',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['mounts' => []]
        );

        $this->assertSame(['mounts' => []], $mount->index(Region::Eu));
    }

    /**
     * Checks that the mount index request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testIndexDefaultsToUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/index',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['mounts' => []],
            Locale::EnUs
        );

        $this->assertSame(['mounts' => []], $mount->index());
    }

    /**
     * Checks that a mount's request goes to the static namespace of the given region.
     *
     * @return void
     */
    public function testGet(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/3',
            ['namespace' => 'static-eu'],
            Region::Eu,
            ['name' => []]
        );

        $this->assertSame(['name' => []], $mount->get(3, Region::Eu));
    }

    /**
     * Checks that a mount's request goes to the US when no region is given, with the locale.
     *
     * @return void
     */
    public function testGetDefaultsToUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/mount/3',
            ['namespace' => 'static-us', 'locale' => 'en_US'],
            Region::Us,
            ['name' => []],
            Locale::EnUs
        );

        $this->assertSame(['name' => []], $mount->get(3));
    }

    /**
     * Checks that a character's mounts are fetched from the profile namespace of their region.
     *
     * @return void
     */
    public function testForCharacter(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/profile/wow/character/realm/character/collections/mounts',
            ['namespace' => 'profile-eu'],
            Region::Eu,
            ['mounts' => []]
        );

        $this->assertSame(['mounts' => []], $mount->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a typed collection makes the same request as forCharacter(), and keeps the whole response.
     *
     * @return void
     */
    public function testForCharacterTyped(): void
    {
        $response = ['mounts' => [['mount' => ['id' => 6, 'name' => 'Brown Horse'], 'is_useable' => true]]];
        $mount = $this->serviceExpecting(
            Mount::class,
            '/profile/wow/character/realm/character/collections/mounts',
            ['namespace' => 'profile-eu', 'locale' => 'en_US'],
            Region::Eu,
            $response,
            Locale::EnUs
        );

        $collection = $mount->forCharacterTyped('character', 'realm', Region::Eu);

        $this->assertSame('Brown Horse', $collection->mounts[0]->name);
        $this->assertSame($response, $collection->raw());
    }

    /**
     * Checks that the locale is sent with the request when one is set.
     *
     * @return void
     */
    public function testForCharacterSendsLocale(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/profile/wow/character/realm/character/collections/mounts',
            ['namespace' => 'profile-eu', 'locale' => 'de_DE'],
            Region::Eu,
            ['mounts' => []],
            Locale::DeDe
        );

        $this->assertSame(['mounts' => []], $mount->forCharacter('character', 'realm', Region::Eu));
    }

    /**
     * Checks that a character's mounts come from the US when no region is given.
     *
     * @return void
     */
    public function testForCharacterDefaultsToUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/profile/wow/character/realm/character/collections/mounts',
            ['namespace' => 'profile-us'],
            Region::Us,
            ['mounts' => []]
        );

        $this->assertSame(['mounts' => []], $mount->forCharacter('character', 'realm'));
    }

    /**
     * Checks that a search sends its criteria, order and page to the static namespace of the given region.
     *
     * @return void
     */
    public function testSearch(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/search/mount',
            [
                'name.en_US' => 'Turtle',
                'namespace' => 'static-eu',
                '_page' => '2',
                '_pageSize' => '50',
                'orderby' => 'id:desc',
            ],
            Region::Eu,
            ['results' => []]
        );

        $page = $mount->search(['name.en_US' => 'Turtle'], 'id:desc', 2, 50, Region::Eu);

        $this->assertSame(['results' => []], $page);
    }

    /**
     * Checks that a search with no arguments gets the first page of 100 from the US.
     *
     * @return void
     */
    public function testSearchDefaultsToFirstPageInUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/search/mount',
            ['namespace' => 'static-us', '_page' => '1', '_pageSize' => '100'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame(['results' => []], $mount->search());
    }

    /**
     * Checks that searching for every result starts from the lowest ID in the given region, and yields each result.
     *
     * @return void
     */
    public function testSearchAll(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/search/mount',
            [
                'name.en_US' => 'Turtle',
                'id' => '[0,]',
                'namespace' => 'static-eu',
                '_page' => '1',
                '_pageSize' => '500',
                'orderby' => 'id',
            ],
            Region::Eu,
            ['results' => [['data' => ['id' => 5]]]]
        );

        $results = $mount->searchAll(['name.en_US' => 'Turtle'], 500, Region::Eu);

        $this->assertSame([['data' => ['id' => 5]]], iterator_to_array($results));
    }

    /**
     * Checks that searching for every result asks the US for 100 at a time by default.
     *
     * @return void
     */
    public function testSearchAllDefaultsToHundredsInUs(): void
    {
        $mount = $this->serviceExpecting(
            Mount::class,
            '/data/wow/search/mount',
            ['id' => '[0,]', 'namespace' => 'static-us', '_page' => '1', '_pageSize' => '100', 'orderby' => 'id'],
            Region::Us,
            ['results' => []]
        );

        $this->assertSame([], iterator_to_array($mount->searchAll()));
    }
}
