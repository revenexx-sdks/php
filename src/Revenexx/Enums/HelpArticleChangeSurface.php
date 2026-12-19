<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticleChangeSurface implements JsonSerializable
{
    private static HelpArticleChangeSurface $SHOP;
    private static HelpArticleChangeSurface $SALESPORTAL;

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

    public static function SHOP(): HelpArticleChangeSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpArticleChangeSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpArticleChangeSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpArticleChangeSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
