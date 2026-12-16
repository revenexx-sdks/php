<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ConsentTextSuggestionLocale implements JsonSerializable
{
    private static ConsentTextSuggestionLocale $DE;
    private static ConsentTextSuggestionLocale $EN;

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

    public static function DE(): ConsentTextSuggestionLocale
    {
        if (!isset(self::$DE)) {
            self::$DE = new ConsentTextSuggestionLocale('de');
        }
        return self::$DE;
    }
    public static function EN(): ConsentTextSuggestionLocale
    {
        if (!isset(self::$EN)) {
            self::$EN = new ConsentTextSuggestionLocale('en');
        }
        return self::$EN;
    }
}
