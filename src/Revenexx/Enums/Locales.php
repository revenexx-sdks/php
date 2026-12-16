<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Locales implements JsonSerializable
{
    private static Locales $DE;
    private static Locales $EN;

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

    public static function DE(): Locales
    {
        if (!isset(self::$DE)) {
            self::$DE = new Locales('de');
        }
        return self::$DE;
    }
    public static function EN(): Locales
    {
        if (!isset(self::$EN)) {
            self::$EN = new Locales('en');
        }
        return self::$EN;
    }
}
