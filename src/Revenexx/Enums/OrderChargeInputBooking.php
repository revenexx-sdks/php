<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderChargeInputBooking implements JsonSerializable
{
    private static OrderChargeInputBooking $BOOKED;
    private static OrderChargeInputBooking $SHOWN;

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

    public static function BOOKED(): OrderChargeInputBooking
    {
        if (!isset(self::$BOOKED)) {
            self::$BOOKED = new OrderChargeInputBooking('booked');
        }
        return self::$BOOKED;
    }
    public static function SHOWN(): OrderChargeInputBooking
    {
        if (!isset(self::$SHOWN)) {
            self::$SHOWN = new OrderChargeInputBooking('shown');
        }
        return self::$SHOWN;
    }
}
