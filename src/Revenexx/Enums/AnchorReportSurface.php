<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnchorReportSurface implements JsonSerializable
{
    private static AnchorReportSurface $SHOP;
    private static AnchorReportSurface $SALESPORTAL;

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

    public static function SHOP(): AnchorReportSurface
    {
        if (!isset(self::$SHOP)) {
            self::$SHOP = new AnchorReportSurface('shop');
        }
        return self::$SHOP;
    }
    public static function SALESPORTAL(): AnchorReportSurface
    {
        if (!isset(self::$SALESPORTAL)) {
            self::$SALESPORTAL = new AnchorReportSurface('sales-portal');
        }
        return self::$SALESPORTAL;
    }
}
