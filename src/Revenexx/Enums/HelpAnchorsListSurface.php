<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpAnchorsListSurface implements JsonSerializable
{
    private static HelpAnchorsListSurface $SHOP;
    private static HelpAnchorsListSurface $SALESPORTAL;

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

    public static function SHOP(): HelpAnchorsListSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpAnchorsListSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpAnchorsListSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpAnchorsListSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
