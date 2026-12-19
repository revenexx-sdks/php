<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpChecklistChangeSurface implements JsonSerializable
{
    private static HelpChecklistChangeSurface $SHOP;
    private static HelpChecklistChangeSurface $SALESPORTAL;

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

    public static function SHOP(): HelpChecklistChangeSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpChecklistChangeSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpChecklistChangeSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpChecklistChangeSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
