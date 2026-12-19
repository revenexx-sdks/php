<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpAnchorWriteSurface implements JsonSerializable
{
    private static HelpAnchorWriteSurface $SHOP;
    private static HelpAnchorWriteSurface $SALESPORTAL;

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

    public static function SHOP(): HelpAnchorWriteSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpAnchorWriteSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpAnchorWriteSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpAnchorWriteSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
