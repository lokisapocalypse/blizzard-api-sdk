<?php

declare(strict_types=1);

namespace Fusani\Blizzard;

use InvalidArgumentException;

/**
 * A language and country the World of Warcraft api has translations for.
 */
enum Locale: string
{
    case EnUs = 'en_US';
    case EsMx = 'es_MX';
    case PtBr = 'pt_BR';
    case DeDe = 'de_DE';
    case EnGb = 'en_GB';
    case EsEs = 'es_ES';
    case FrFr = 'fr_FR';
    case ItIt = 'it_IT';
    case RuRu = 'ru_RU';
    case KoKr = 'ko_KR';
    case ZhTw = 'zh_TW';
    case ZhCn = 'zh_CN';

    /**
     * Get the locale for a string such as `en_US`. The api ignores one it doesn't know, so that's an error here.
     *
     * @param string $locale the locale, spelled exactly as the api does
     * @return self
     * @throws InvalidArgumentException if the api doesn't support the locale
     */
    public static function fromString(string $locale): self
    {
        return self::tryFrom($locale) ?? throw new InvalidArgumentException(sprintf(
            '"%s" is not a supported locale. Use one of: %s.',
            $locale,
            implode(', ', array_column(self::cases(), 'value'))
        ));
    }
}
