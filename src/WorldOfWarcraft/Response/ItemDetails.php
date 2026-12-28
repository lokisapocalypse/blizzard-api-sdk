<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * One item, with its quality, level, class and prices.
 *
 * It has the fields most apps need. raw() has everything the api sent, such as the stats and spells in `preview_item`.
 */
final class ItemDetails
{
    /** @var int its ID */
    public readonly int $id;

    /** @var string its name */
    public readonly string $name;

    /** @var string|null the text the game shows in quotes under it, or null if there's none */
    public readonly ?string $description;

    /** @var NamedType its quality, e.g. `COMMON`, `EPIC` or `LEGENDARY` */
    public readonly NamedType $quality;

    /** @var int its base item level, which can differ from the one in `preview_item` */
    public readonly int $level;

    /** @var int the level a character needs to use it, which can differ from the one in `preview_item` */
    public readonly int $requiredLevel;

    /** @var NamedReference its class, e.g. Weapon */
    public readonly NamedReference $itemClass;

    /** @var ItemSubclass its subclass, e.g. Sword */
    public readonly ItemSubclass $itemSubclass;

    /** @var NamedType where it's worn, e.g. `HEAD` or `WEAPON`, or `NON_EQUIP` if it isn't */
    public readonly NamedType $inventoryType;

    /** @var NamedType|null when it binds, e.g. `ON_ACQUIRE` or `ON_EQUIP`, or null if it doesn't */
    public readonly ?NamedType $binding;

    /** @var bool whether it can be equipped */
    public readonly bool $isEquippable;

    /** @var bool whether more than one fits in a bag slot */
    public readonly bool $isStackable;

    /** @var int how many a character can have, or 0 if there's no limit */
    public readonly int $maxCount;

    /** @var int the price in copper of `$purchaseQuantity` of them, set even if no vendor sells it */
    public readonly int $purchasePrice;

    /** @var int how many `$purchasePrice` is for */
    public readonly int $purchaseQuantity;

    /** @var int what a vendor pays for one, in copper, or 0 if vendors don't buy it */
    public readonly int $sellPrice;

    /** @var array<mixed> the decoded response */
    private readonly array $response;

    /**
     * Build an item from the api's response.
     *
     * @param array<mixed> $response the decoded response, as `Item::get()` returns it
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(array $response)
    {
        $reader = new ResponseReader($response);
        $binding = $reader->optionalObject('preview_item')?->optionalObject('binding');

        $this->id = $reader->int('id');
        $this->name = $reader->string('name');
        $this->description = $reader->optionalString('description');
        $this->quality = new NamedType($reader->object('quality'));
        $this->level = $reader->int('level');
        $this->requiredLevel = $reader->int('required_level');
        $this->itemClass = new NamedReference($reader->object('item_class'));
        $this->itemSubclass = new ItemSubclass($reader->object('item_subclass'));
        $this->inventoryType = new NamedType($reader->object('inventory_type'));
        $this->binding = $binding === null ? null : new NamedType($binding);
        $this->isEquippable = $reader->bool('is_equippable');
        $this->isStackable = $reader->bool('is_stackable');
        $this->maxCount = $reader->int('max_count');
        $this->purchasePrice = $reader->int('purchase_price');
        $this->purchaseQuantity = $reader->int('purchase_quantity');
        $this->sellPrice = $reader->int('sell_price');
        $this->response = $response;
    }

    /**
     * Get everything the api sent, including the fields without a property of their own.
     *
     * @return array<mixed> the decoded response, the same as `Item::get()` returns
     */
    public function raw(): array
    {
        return $this->response;
    }
}
