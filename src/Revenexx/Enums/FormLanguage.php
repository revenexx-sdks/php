<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormLanguage implements JsonSerializable
{
    private static FormLanguage $DE;
    private static FormLanguage $EN;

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

    public static function DE(): FormLanguage
    {
        if (!isset(self::$DE)) {
            self::$DE = new FormLanguage('de');
        }
        return self::$DE;
    }
    public static function EN(): FormLanguage
    {
        if (!isset(self::$EN)) {
            self::$EN = new FormLanguage('en');
        }
        return self::$EN;
    }
}
