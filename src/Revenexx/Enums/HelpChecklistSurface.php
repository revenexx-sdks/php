<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpChecklistSurface implements JsonSerializable
{
    private static HelpChecklistSurface $SHOP;
    private static HelpChecklistSurface $SALESPORTAL;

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

    public static function SHOP(): HelpChecklistSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpChecklistSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpChecklistSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpChecklistSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
