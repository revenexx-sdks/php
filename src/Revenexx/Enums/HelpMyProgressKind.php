<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpMyProgressKind implements JsonSerializable
{
    private static HelpMyProgressKind $WELCOME;
    private static HelpMyProgressKind $TOUR;
    private static HelpMyProgressKind $ITEM;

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

    public static function WELCOME(): HelpMyProgressKind
    {
        if (!isset(self::$WELCOME)) {
            self::$WELCOME = new HelpMyProgressKind('welcome');
        }
        return self::$WELCOME;
    }
    public static function TOUR(): HelpMyProgressKind
    {
        if (!isset(self::$TOUR)) {
            self::$TOUR = new HelpMyProgressKind('tour');
        }
        return self::$TOUR;
    }
    public static function ITEM(): HelpMyProgressKind
    {
        if (!isset(self::$ITEM)) {
            self::$ITEM = new HelpMyProgressKind('item');
        }
        return self::$ITEM;
    }
}
