<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpTourChangeSurface implements JsonSerializable
{
    private static HelpTourChangeSurface $SHOP;
    private static HelpTourChangeSurface $SALESPORTAL;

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

    public static function SHOP(): HelpTourChangeSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpTourChangeSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpTourChangeSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpTourChangeSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
