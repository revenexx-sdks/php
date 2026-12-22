<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MarketingConsentsConsentTextsSuggestionLocale implements JsonSerializable
{
    private static MarketingConsentsConsentTextsSuggestionLocale $DE;
    private static MarketingConsentsConsentTextsSuggestionLocale $EN;

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public static function DE(): MarketingConsentsConsentTextsSuggestionLocale
    {
        if (!isset(self::$DE)) {
            self::$DE = new MarketingConsentsConsentTextsSuggestionLocale('de');
        }
        return self::$DE;
    }
    public static function EN(): MarketingConsentsConsentTextsSuggestionLocale
    {
        if (!isset(self::$EN)) {
            self::$EN = new MarketingConsentsConsentTextsSuggestionLocale('en');
        }
        return self::$EN;
    }
}
