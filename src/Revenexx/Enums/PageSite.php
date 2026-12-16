<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PageSite implements JsonSerializable
{
    private static PageSite $SHOP;
    private static PageSite $SALESPORTAL;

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

    public static function SHOP(): PageSite
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new PageSite('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): PageSite
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new PageSite('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
