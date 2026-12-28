<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutPriceSource implements JsonSerializable
{
    private static OrderCheckoutPriceSource $PRICES;
    private static OrderCheckoutPriceSource $AGREED;
    private static OrderCheckoutPriceSource $QUOTE;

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

    public static function PRICES(): OrderCheckoutPriceSource
    {
        if (!isset(self::$PRICES)) {
            self::$PRICES = new OrderCheckoutPriceSource('prices');
        }
        return self::$PRICES;
    }
    public static function AGREED(): OrderCheckoutPriceSource
    {
        if (!isset(self::$AGREED)) {
            self::$AGREED = new OrderCheckoutPriceSource('agreed');
        }
        return self::$AGREED;
    }
    public static function QUOTE(): OrderCheckoutPriceSource
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new OrderCheckoutPriceSource('quote');
        }
        return self::$QUOTE;
    }
}
