<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutPlaceWith implements JsonSerializable
{
    private static OrderCheckoutPlaceWith $ORDERS;
    private static OrderCheckoutPlaceWith $PROCUREMENT;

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

    public static function ORDERS(): OrderCheckoutPlaceWith
    {
        if (!isset(self::$ORDERS)) {
            self::$ORDERS = new OrderCheckoutPlaceWith('orders');
        }
        return self::$ORDERS;
    }
    public static function PROCUREMENT(): OrderCheckoutPlaceWith
    {
        if (!isset(self::$PROCUREMENT)) {
            self::$PROCUREMENT = new OrderCheckoutPlaceWith('procurement');
        }
        return self::$PROCUREMENT;
    }
}
