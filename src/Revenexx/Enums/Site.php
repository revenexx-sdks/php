<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Site implements JsonSerializable
{
    private static Site $SHOP;
    private static Site $SALESPORTAL;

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

    public static function SHOP(): Site
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new Site('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): Site
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new Site('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
