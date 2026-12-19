<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpAnchorSurface implements JsonSerializable
{
    private static HelpAnchorSurface $SHOP;
    private static HelpAnchorSurface $SALESPORTAL;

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

    public static function SHOP(): HelpAnchorSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpAnchorSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpAnchorSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpAnchorSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
