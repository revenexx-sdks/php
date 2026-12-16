<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Slot implements JsonSerializable
{
    private static Slot $LOGOLIGHT;
    private static Slot $LOGOONCOLOR;
    private static Slot $SYMBOL;
    private static Slot $FAVICON;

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

    public static function LOGOLIGHT(): Slot
    {
        if (!isset(self::$LOGOLIGHT)) {
            self::$LOGOLIGHT = new Slot('logo_light');
        }
        return self::$LOGOLIGHT;
    }
    public static function LOGOONCOLOR(): Slot
    {
        if (!isset(self::$LOGOONCOLOR)) {
            self::$LOGOONCOLOR = new Slot('logo_on_color');
        }
        return self::$LOGOONCOLOR;
    }
    public static function SYMBOL(): Slot
    {
        if (!isset(self::$SYMBOL)) {
            self::$SYMBOL = new Slot('symbol');
        }
        return self::$SYMBOL;
    }
    public static function FAVICON(): Slot
    {
        if (!isset(self::$FAVICON)) {
            self::$FAVICON = new Slot('favicon');
        }
        return self::$FAVICON;
    }
}
