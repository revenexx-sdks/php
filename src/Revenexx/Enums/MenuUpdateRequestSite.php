<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MenuUpdateRequestSite implements JsonSerializable
{
    private static MenuUpdateRequestSite $SHOP;
    private static MenuUpdateRequestSite $SALESPORTAL;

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

    public static function SHOP(): MenuUpdateRequestSite
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new MenuUpdateRequestSite('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): MenuUpdateRequestSite
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new MenuUpdateRequestSite('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
