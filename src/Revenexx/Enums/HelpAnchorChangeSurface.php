<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpAnchorChangeSurface implements JsonSerializable
{
    private static HelpAnchorChangeSurface $SHOP;
    private static HelpAnchorChangeSurface $SALESPORTAL;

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

    public static function SHOP(): HelpAnchorChangeSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpAnchorChangeSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpAnchorChangeSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpAnchorChangeSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
