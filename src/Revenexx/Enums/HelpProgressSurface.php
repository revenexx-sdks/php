<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpProgressSurface implements JsonSerializable
{
    private static HelpProgressSurface $SHOP;
    private static HelpProgressSurface $SALESPORTAL;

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

    public static function SHOP(): HelpProgressSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpProgressSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpProgressSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpProgressSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
