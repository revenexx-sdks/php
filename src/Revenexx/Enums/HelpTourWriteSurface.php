<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpTourWriteSurface implements JsonSerializable
{
    private static HelpTourWriteSurface $SHOP;
    private static HelpTourWriteSurface $SALESPORTAL;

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

    public static function SHOP(): HelpTourWriteSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new HelpTourWriteSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): HelpTourWriteSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new HelpTourWriteSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
