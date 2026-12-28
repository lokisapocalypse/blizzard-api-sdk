<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ItemDetails::class)]
#[CoversClass(ItemSubclass::class)]
#[CoversClass(NamedReference::class)]
#[CoversClass(NamedType::class)]
#[CoversClass(ResponseReader::class)]
class ItemDetailsTest extends TestCase
{
    /**
     * Checks that every property is read from a real retail response.
     *
     * @return void
     */
    public function testReadsItem(): void
    {
        $item = new ItemDetails($this->fixture('item'));

        $this->assertSame(19019, $item->id);
        $this->assertSame('Thunderfury, Blessed Blade of the Windseeker', $item->name);
        $this->assertNull($item->description);
        $this->assertSame('LEGENDARY', $item->quality->type);
        $this->assertSame('Legendary', $item->quality->name);
        $this->assertSame(29, $item->level);
        $this->assertSame(25, $item->requiredLevel);
        $this->assertSame(2, $item->itemClass->id);
        $this->assertSame('Weapon', $item->itemClass->name);
        $this->assertSame(7, $item->itemSubclass->id);
        $this->assertSame('Sword', $item->itemSubclass->name);
        $this->assertSame('WEAPON', $item->inventoryType->type);
        $this->assertSame('One-Hand', $item->inventoryType->name);
        $this->assertSame('ON_ACQUIRE', $item->binding?->type);
        $this->assertSame('Binds when picked up', $item->binding->name);
        $this->assertTrue($item->isEquippable);
        $this->assertFalse($item->isStackable);
        $this->assertSame(1, $item->maxCount);
        $this->assertSame(162276, $item->purchasePrice);
        $this->assertSame(1, $item->purchaseQuantity);
        $this->assertSame(32455, $item->sellPrice);
    }

    /**
     * Checks that names are in English when a real Classic Era response has every translation, that a subclass without
     * a name is read as null, and that raw() keeps everything.
     *
     * @return void
     */
    public function testReadsEnglishFromEveryLocale(): void
    {
        $response = $this->fixture('item-every-locale');
        $item = new ItemDetails($response);

        $this->assertSame('WoW Token', $item->name);
        $this->assertSame('Common', $item->quality->name);
        $this->assertSame('WoW Token', $item->itemClass->name);
        $this->assertSame(0, $item->itemSubclass->id);
        $this->assertNull($item->itemSubclass->name);
        $this->assertSame('NON_EQUIP', $item->inventoryType->type);
        $this->assertSame('ON_ACQUIRE', $item->binding?->type);
        $this->assertSame('Binds when picked up', $item->binding->name);
        $this->assertSame($response, $item->raw());
    }

    /**
     * Checks that the binding is null for an item that doesn't bind, and for one without a preview.
     *
     * @param array<string, mixed>|null $preview the preview in the response
     * @return void
     */
    #[DataProvider('previewsWithoutBinding')]
    public function testBindingIsNullWithoutOne(?array $preview): void
    {
        $response = array_replace($this->fixture('item'), ['preview_item' => $preview]);

        $this->assertNull(new ItemDetails($response)->binding);
    }

    /**
     * Get previews that don't say when the item binds.
     *
     * @return array<string, array{array<string, mixed>|null}>
     */
    public static function previewsWithoutBinding(): array
    {
        return [
            'preview without a binding' => [['name' => 'Refreshing Spring Water']],
            'no preview' => [null],
        ];
    }

    /**
     * Checks that a description is read when there is one, in English if it has every translation.
     *
     * @param string|array<string, string> $description the description in the response
     * @return void
     */
    #[DataProvider('descriptions')]
    public function testReadsDescription(string|array $description): void
    {
        $response = array_replace($this->fixture('item'), ['description' => $description]);

        $this->assertSame('Smells of smoke.', new ItemDetails($response)->description);
    }

    /**
     * Get a description with and without translations.
     *
     * @return array<string, array{string|array<string, string>}>
     */
    public static function descriptions(): array
    {
        return [
            'one locale' => ['Smells of smoke.'],
            'every locale' => [['de_DE' => 'Riecht nach Rauch.', 'en_US' => 'Smells of smoke.']],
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

        new ItemDetails(array_replace($this->fixture('item'), $changes));
    }

    /**
     * Get responses with a field that's missing or has the wrong type.
     *
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function unexpectedFields(): array
    {
        return [
            'missing level' => [['level' => null], 'level'],
            'missing quality' => [['quality' => null], 'quality'],
            'class without a name' => [['item_class' => ['id' => 2]], 'item_class.name'],
            'subclass without an id' => [['item_subclass' => ['name' => 'Sword']], 'item_subclass.id'],
            'binding without a type' => [
                ['preview_item' => ['binding' => ['name' => 'Binds when picked up']]],
                'preview_item.binding.type',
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
