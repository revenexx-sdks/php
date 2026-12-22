<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpSurface implements JsonSerializable
{
    private static HelpSurface $SHOP;
    private static HelpSurface $SALESPORTAL;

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

    public static function SHOP(): HelpSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
