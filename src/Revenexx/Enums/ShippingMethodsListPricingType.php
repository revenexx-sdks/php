<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ShippingMethodsListPricingType implements JsonSerializable
{
    private static ShippingMethodsListPricingType $FIXED;
    private static ShippingMethodsListPricingType $FREE;
    private static ShippingMethodsListPricingType $MATRIX;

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

    public static function FIXED(): ShippingMethodsListPricingType
    {
        if (!isset(self::$FIXED)) {
            self::$FIXED = new ShippingMethodsListPricingType('fixed');
        }
        return self::$FIXED;
    }
    public static function FREE(): ShippingMethodsListPricingType
    {
        if (!isset(self::$FREE)) {
            self::$FREE = new ShippingMethodsListPricingType('free');
        }
        return self::$FREE;
    }
    public static function MATRIX(): ShippingMethodsListPricingType
    {
        if (!isset(self::$MATRIX)) {
            self::$MATRIX = new ShippingMethodsListPricingType('matrix');
        }
        return self::$MATRIX;
    }
}
