<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderSavingsReasons implements JsonSerializable
{
    private static OrderSavingsReasons $PROMOTION;
    private static OrderSavingsReasons $CUSTOMERPRICE;
    private static OrderSavingsReasons $RRP;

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

    public static function PROMOTION(): OrderSavingsReasons
    {
        if (!isset(self::$PROMOTION)) {
            self::$PROMOTION = new OrderSavingsReasons('promotion');
        }
        return self::$PROMOTION;
    }
    public static function CUSTOMERPRICE(): OrderSavingsReasons
    {
        if (!isset(self::$CUSTOMERPRICE)) {
            self::$CUSTOMERPRICE = new OrderSavingsReasons('customer_price');
        }
        return self::$CUSTOMERPRICE;
    }
    public static function RRP(): OrderSavingsReasons
    {
        if (!isset(self::$RRP)) {
            self::$RRP = new OrderSavingsReasons('rrp');
        }
        return self::$RRP;
    }
}
