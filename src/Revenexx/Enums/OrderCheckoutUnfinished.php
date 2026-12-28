<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutUnfinished implements JsonSerializable
{
    private static OrderCheckoutUnfinished $CART;
    private static OrderCheckoutUnfinished $QUOTE;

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

    public static function CART(): OrderCheckoutUnfinished
    {
        if (!isset(self::$CART)) {
            self::$CART = new OrderCheckoutUnfinished('cart');
        }
        return self::$CART;
    }
    public static function QUOTE(): OrderCheckoutUnfinished
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new OrderCheckoutUnfinished('quote');
        }
        return self::$QUOTE;
    }
}
