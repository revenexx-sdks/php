<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutChargeDisplay implements JsonSerializable
{
    private static OrderCheckoutChargeDisplay $INCLUDED;
    private static OrderCheckoutChargeDisplay $OWNLINE;
    private static OrderCheckoutChargeDisplay $NOTE;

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

    public static function INCLUDED(): OrderCheckoutChargeDisplay
    {
        if (!isset(self::$INCLUDED)) {
            self::$INCLUDED = new OrderCheckoutChargeDisplay('included');
        }
        return self::$INCLUDED;
    }
    public static function OWNLINE(): OrderCheckoutChargeDisplay
    {
        if (!isset(self::$OWNLINE)) {
            self::$OWNLINE = new OrderCheckoutChargeDisplay('own_line');
        }
        return self::$OWNLINE;
    }
    public static function NOTE(): OrderCheckoutChargeDisplay
    {
        if (!isset(self::$NOTE)) {
            self::$NOTE = new OrderCheckoutChargeDisplay('note');
        }
        return self::$NOTE;
    }
}
