<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Locale implements JsonSerializable
{
    private static Locale $DE;
    private static Locale $EN;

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

    public static function DE(): Locale
    {
        if (!isset(self::$DE)) {
            self::$DE = new Locale('de');
        }
        return self::$DE;
    }
    public static function EN(): Locale
    {
        if (!isset(self::$EN)) {
            self::$EN = new Locale('en');
        }
        return self::$EN;
    }
}
