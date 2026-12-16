<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PriceCompareReason implements JsonSerializable
{
    private static PriceCompareReason $PROMOTION;
    private static PriceCompareReason $CUSTOMERPRICE;
    private static PriceCompareReason $RRP;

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

    public static function PROMOTION(): PriceCompareReason
    {
        if (!isset(self::$PROMOTION)) {
            self::$PROMOTION = new PriceCompareReason('promotion');
        }
        return self::$PROMOTION;
    }
    public static function CUSTOMERPRICE(): PriceCompareReason
    {
        if (!isset(self::$CUSTOMERPRICE)) {
            self::$CUSTOMERPRICE = new PriceCompareReason('customer_price');
        }
        return self::$CUSTOMERPRICE;
    }
    public static function RRP(): PriceCompareReason
    {
        if (!isset(self::$RRP)) {
            self::$RRP = new PriceCompareReason('rrp');
        }
        return self::$RRP;
    }
}
