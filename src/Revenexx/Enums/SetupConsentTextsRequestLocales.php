<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SetupConsentTextsRequestLocales implements JsonSerializable
{
    private static SetupConsentTextsRequestLocales $DE;
    private static SetupConsentTextsRequestLocales $EN;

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

    public static function DE(): SetupConsentTextsRequestLocales
    {
        if (!isset(self::$DE)) {
            self::$DE = new SetupConsentTextsRequestLocales('de');
        }
        return self::$DE;
    }
    public static function EN(): SetupConsentTextsRequestLocales
    {
        if (!isset(self::$EN)) {
            self::$EN = new SetupConsentTextsRequestLocales('en');
        }
        return self::$EN;
    }
}
