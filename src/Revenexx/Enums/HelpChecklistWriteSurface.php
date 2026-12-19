<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpChecklistWriteSurface implements JsonSerializable
{
    private static HelpChecklistWriteSurface $SHOP;
    private static HelpChecklistWriteSurface $SALESPORTAL;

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

    public static function SHOP(): HelpChecklistWriteSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpChecklistWriteSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpChecklistWriteSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpChecklistWriteSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
