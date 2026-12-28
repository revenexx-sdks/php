<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutOpenChoice implements JsonSerializable
{
    private static OrderCheckoutOpenChoice $SHIPPINGADDRESS;
    private static OrderCheckoutOpenChoice $SHIPPINGMETHOD;
    private static OrderCheckoutOpenChoice $PAYMENTMETHOD;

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

    public static function SHIPPINGADDRESS(): OrderCheckoutOpenChoice
    {
        if (!isset(self::$SHIPPINGADDRESS)) {
            self::$SHIPPINGADDRESS = new OrderCheckoutOpenChoice('shipping_address');
        }
        return self::$SHIPPINGADDRESS;
    }
    public static function SHIPPINGMETHOD(): OrderCheckoutOpenChoice
    {
        if (!isset(self::$SHIPPINGMETHOD)) {
            self::$SHIPPINGMETHOD = new OrderCheckoutOpenChoice('shipping_method');
        }
        return self::$SHIPPINGMETHOD;
    }
    public static function PAYMENTMETHOD(): OrderCheckoutOpenChoice
    {
        if (!isset(self::$PAYMENTMETHOD)) {
            self::$PAYMENTMETHOD = new OrderCheckoutOpenChoice('payment_method');
        }
        return self::$PAYMENTMETHOD;
    }
}
