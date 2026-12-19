<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticleSurface implements JsonSerializable
{
    private static HelpArticleSurface $SHOP;
    private static HelpArticleSurface $SALESPORTAL;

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

    public static function SHOP(): HelpArticleSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpArticleSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpArticleSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpArticleSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
