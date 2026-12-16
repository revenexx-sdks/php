<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MenuSite implements JsonSerializable
{
    private static MenuSite $SHOP;
    private static MenuSite $SALESPORTAL;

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

    public static function SHOP(): MenuSite
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new MenuSite('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): MenuSite
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new MenuSite('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
