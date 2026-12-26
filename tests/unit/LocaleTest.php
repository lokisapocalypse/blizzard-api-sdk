<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Locale::class)]
class LocaleTest extends TestCase
{
    /**
     * Checks that a supported code gives its locale.
     *
     * @return void
     */
    public function testFromString(): void
    {
        $this->assertSame(Locale::PtBr, Locale::fromString('pt_BR'));
    }

    /**
     * Lists codes the api would ignore.
     *
     * @return array<string, array{string}>
     */
    public static function unsupportedProvider(): array
    {
        return [
            'dash' => ['en-US'],
            'wrong case' => ['en_us'],
            'unknown' => ['nl_NL'],
            'empty' => [''],
        ];
    }

    /**
     * Checks that an unsupported code is rejected with an error that names it and the supported ones.
     *
     * @param string $locale the code to try
     * @return void
     */
    #[DataProvider('unsupportedProvider')]
    public function testFromStringRejectsUnsupportedLocale(string $locale): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            sprintf('"%s" is not a supported locale. Use one of: en_US, es_MX,', $locale)
        );

        Locale::fromString($locale);
    }
}
