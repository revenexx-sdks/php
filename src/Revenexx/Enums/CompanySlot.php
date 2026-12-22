<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CompanySlot implements JsonSerializable
{
    private static CompanySlot $LOGOLIGHT;
    private static CompanySlot $LOGOONCOLOR;
    private static CompanySlot $SYMBOL;
    private static CompanySlot $FAVICON;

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

    public static function LOGOLIGHT(): CompanySlot
    {
        if (!isset(self::$LOGOLIGHT)) {
            self::$LOGOLIGHT = new CompanySlot('logo_light');
        }
        return self::$LOGOLIGHT;
    }
    public static function LOGOONCOLOR(): CompanySlot
    {
        if (!isset(self::$LOGOONCOLOR)) {
            self::$LOGOONCOLOR = new CompanySlot('logo_on_color');
        }
        return self::$LOGOONCOLOR;
    }
    public static function SYMBOL(): CompanySlot
    {
        if (!isset(self::$SYMBOL)) {
            self::$SYMBOL = new CompanySlot('symbol');
        }
        return self::$SYMBOL;
    }
    public static function FAVICON(): CompanySlot
    {
        if (!isset(self::$FAVICON)) {
            self::$FAVICON = new CompanySlot('favicon');
        }
        return self::$FAVICON;
    }
}
