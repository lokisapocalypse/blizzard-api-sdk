<?php

declare(strict_types=1);

namespace Fusani\Blizzard\WorldOfWarcraft\Response;

use Fusani\Blizzard\Exception\BlizzardException;

/**
 * One realm, with its type, time zone and connected realm.
 */
final class RealmDetails
{
    /** @var int its ID */
    public readonly int $id;

    /** @var string its name */
    public readonly string $name;

    /** @var string what the services take as the realm, e.g. `area-52` */
    public readonly string $slug;

    /** @var NamedType its type, e.g. `NORMAL`, `RP`, `PVP` or `PVP_RP` */
    public readonly NamedType $type;

    /** @var NamedReference the region it's in, as the api names it, e.g. North America */
    public readonly NamedReference $region;

    /** @var int the ID of its connected realm, which the connected realm and auction services take */
    public readonly int $connectedRealmId;

    /** @var string the group it's listed under, e.g. United States or Classic Era */
    public readonly string $category;

    /** @var string the language its players use, without an underscore, e.g. `enUS` */
    public readonly string $locale;

    /** @var string its time zone, e.g. `America/New_York` */
    public readonly string $timezone;

    /** @var bool whether it's a tournament realm */
    public readonly bool $isTournament;

    /** @var array<mixed> the decoded response */
    private readonly array $response;

    /**
     * Build a realm from the api's response.
     *
     * @param array<mixed> $response the decoded response, as `Realm::get()` returns it
     * @throws BlizzardException if a field is missing or has an unexpected type
     */
    public function __construct(array $response)
    {
        $reader = new ResponseReader($response);

        $this->id = $reader->int('id');
        $this->name = $reader->string('name');
        $this->slug = $reader->string('slug');
        $this->type = new NamedType($reader->object('type'));
        $this->region = new NamedReference($reader->object('region'));
        $this->connectedRealmId = $reader->object('connected_realm')->idInLink('connected-realm');
        $this->category = $reader->string('category');
        $this->locale = $reader->string('locale');
        $this->timezone = $reader->string('timezone');
        $this->isTournament = $reader->bool('is_tournament');
        $this->response = $response;
    }

    /**
     * Get everything the api sent, including the fields without a property of their own.
     *
     * @return array<mixed> the decoded response, the same as `Realm::get()` returns
     */
    public function raw(): array
    {
        return $this->response;
    }
}
