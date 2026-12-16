<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderItemCompareReason implements JsonSerializable
{
    private static OrderItemCompareReason $PROMOTION;
    private static OrderItemCompareReason $CUSTOMERPRICE;
    private static OrderItemCompareReason $RRP;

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

    public static function PROMOTION(): OrderItemCompareReason
    {
        if (!isset(self::$PROMOTION)) {
            self::$PROMOTION = new OrderItemCompareReason('promotion');
        }
        return self::$PROMOTION;
    }
    public static function CUSTOMERPRICE(): OrderItemCompareReason
    {
        if (!isset(self::$CUSTOMERPRICE)) {
            self::$CUSTOMERPRICE = new OrderItemCompareReason('customer_price');
        }
        return self::$CUSTOMERPRICE;
    }
    public static function RRP(): OrderItemCompareReason
    {
        if (!isset(self::$RRP)) {
            self::$RRP = new OrderItemCompareReason('rrp');
        }
        return self::$RRP;
    }
}
