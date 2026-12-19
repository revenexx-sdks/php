<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticleWriteSurface implements JsonSerializable
{
    private static HelpArticleWriteSurface $SHOP;
    private static HelpArticleWriteSurface $SALESPORTAL;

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

    public static function SHOP(): HelpArticleWriteSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpArticleWriteSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpArticleWriteSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpArticleWriteSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
