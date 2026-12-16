<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PageUpdateRequestSite implements JsonSerializable
{
    private static PageUpdateRequestSite $SHOP;
    private static PageUpdateRequestSite $SALESPORTAL;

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

    public static function SHOP(): PageUpdateRequestSite
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new PageUpdateRequestSite('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): PageUpdateRequestSite
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new PageUpdateRequestSite('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
