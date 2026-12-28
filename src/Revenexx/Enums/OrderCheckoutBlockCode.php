<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutBlockCode implements JsonSerializable
{
    private static OrderCheckoutBlockCode $UNORDERABLEPOSITION;
    private static OrderCheckoutBlockCode $NOTHINGORDERABLE;
    private static OrderCheckoutBlockCode $PROVISIONALPRICE;
    private static OrderCheckoutBlockCode $TOOMANYPOSITIONS;
    private static OrderCheckoutBlockCode $NOSHIPPINGMETHOD;
    private static OrderCheckoutBlockCode $NOPAYMENTMETHOD;
    private static OrderCheckoutBlockCode $PERMISSIONDENIED;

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

    public static function UNORDERABLEPOSITION(): OrderCheckoutBlockCode
    {
        if (!isset(self::$UNORDERABLEPOSITION)) {
            self::$UNORDERABLEPOSITION = new OrderCheckoutBlockCode('unorderable_position');
        }
        return self::$UNORDERABLEPOSITION;
    }
    public static function NOTHINGORDERABLE(): OrderCheckoutBlockCode
    {
        if (!isset(self::$NOTHINGORDERABLE)) {
            self::$NOTHINGORDERABLE = new OrderCheckoutBlockCode('nothing_orderable');
        }
        return self::$NOTHINGORDERABLE;
    }
    public static function PROVISIONALPRICE(): OrderCheckoutBlockCode
    {
        if (!isset(self::$PROVISIONALPRICE)) {
            self::$PROVISIONALPRICE = new OrderCheckoutBlockCode('provisional_price');
        }
        return self::$PROVISIONALPRICE;
    }
    public static function TOOMANYPOSITIONS(): OrderCheckoutBlockCode
    {
        if (!isset(self::$TOOMANYPOSITIONS)) {
            self::$TOOMANYPOSITIONS = new OrderCheckoutBlockCode('too_many_positions');
        }
        return self::$TOOMANYPOSITIONS;
    }
    public static function NOSHIPPINGMETHOD(): OrderCheckoutBlockCode
    {
        if (!isset(self::$NOSHIPPINGMETHOD)) {
            self::$NOSHIPPINGMETHOD = new OrderCheckoutBlockCode('no_shipping_method');
        }
        return self::$NOSHIPPINGMETHOD;
    }
    public static function NOPAYMENTMETHOD(): OrderCheckoutBlockCode
    {
        if (!isset(self::$NOPAYMENTMETHOD)) {
            self::$NOPAYMENTMETHOD = new OrderCheckoutBlockCode('no_payment_method');
        }
        return self::$NOPAYMENTMETHOD;
    }
    public static function PERMISSIONDENIED(): OrderCheckoutBlockCode
    {
        if (!isset(self::$PERMISSIONDENIED)) {
            self::$PERMISSIONDENIED = new OrderCheckoutBlockCode('permission_denied');
        }
        return self::$PERMISSIONDENIED;
    }
}
