<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpProgressKind implements JsonSerializable
{
    private static HelpProgressKind $WELCOME;
    private static HelpProgressKind $TOUR;
    private static HelpProgressKind $ITEM;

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

    public static function WELCOME(): HelpProgressKind
    {
        if (!isset(self::$WELCOME)) {
            self::$WELCOME = new HelpProgressKind('welcome');
        }
        return self::$WELCOME;
    }
    public static function TOUR(): HelpProgressKind
    {
        if (!isset(self::$TOUR)) {
            self::$TOUR = new HelpProgressKind('tour');
        }
        return self::$TOUR;
    }
    public static function ITEM(): HelpProgressKind
    {
        if (!isset(self::$ITEM)) {
            self::$ITEM = new HelpProgressKind('item');
        }
        return self::$ITEM;
    }
}
