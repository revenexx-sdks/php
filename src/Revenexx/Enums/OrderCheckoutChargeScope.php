<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutChargeScope implements JsonSerializable
{
    private static OrderCheckoutChargeScope $LINE;
    private static OrderCheckoutChargeScope $ORDER;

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

    public static function LINE(): OrderCheckoutChargeScope
    {
        if (!isset(self::$LINE)) {
            self::$LINE = new OrderCheckoutChargeScope('line');
        }
        return self::$LINE;
    }
    public static function ORDER(): OrderCheckoutChargeScope
    {
        if (!isset(self::$ORDER)) {
            self::$ORDER = new OrderCheckoutChargeScope('order');
        }
        return self::$ORDER;
    }
}
