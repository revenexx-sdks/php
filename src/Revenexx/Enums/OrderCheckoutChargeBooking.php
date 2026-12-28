<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutChargeBooking implements JsonSerializable
{
    private static OrderCheckoutChargeBooking $BOOKED;
    private static OrderCheckoutChargeBooking $SHOWN;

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

    public static function BOOKED(): OrderCheckoutChargeBooking
    {
        if (!isset(self::$BOOKED)) {
            self::$BOOKED = new OrderCheckoutChargeBooking('booked');
        }
        return self::$BOOKED;
    }
    public static function SHOWN(): OrderCheckoutChargeBooking
    {
        if (!isset(self::$SHOWN)) {
            self::$SHOWN = new OrderCheckoutChargeBooking('shown');
        }
        return self::$SHOWN;
    }
}
