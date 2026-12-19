<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PagesPageSite implements JsonSerializable
{
    private static PagesPageSite $SHOP;
    private static PagesPageSite $SALESPORTAL;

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

    public static function SHOP(): PagesPageSite
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new PagesPageSite('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): PagesPageSite
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new PagesPageSite('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
