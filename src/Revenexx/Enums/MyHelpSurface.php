<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MyHelpSurface implements JsonSerializable
{
    private static MyHelpSurface $SHOP;
    private static MyHelpSurface $SALESPORTAL;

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

    public static function SHOP(): MyHelpSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new MyHelpSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): MyHelpSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new MyHelpSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
