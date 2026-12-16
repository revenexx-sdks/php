<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SiteSettingSite implements JsonSerializable
{
    private static SiteSettingSite $SHOP;
    private static SiteSettingSite $SALESPORTAL;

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

    public static function SHOP(): SiteSettingSite
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new SiteSettingSite('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): SiteSettingSite
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new SiteSettingSite('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
