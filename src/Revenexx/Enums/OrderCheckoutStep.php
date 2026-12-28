<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutStep implements JsonSerializable
{
    private static OrderCheckoutStep $WRITING;
    private static OrderCheckoutStep $ANNOUNCING;
    private static OrderCheckoutStep $UNDOING;
    private static OrderCheckoutStep $RELEASING;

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

    public static function WRITING(): OrderCheckoutStep
    {
        if (!isset(self::$WRITING)) {
            self::$WRITING = new OrderCheckoutStep('writing');
        }
        return self::$WRITING;
    }
    public static function ANNOUNCING(): OrderCheckoutStep
    {
        if (!isset(self::$ANNOUNCING)) {
            self::$ANNOUNCING = new OrderCheckoutStep('announcing');
        }
        return self::$ANNOUNCING;
    }
    public static function UNDOING(): OrderCheckoutStep
    {
        if (!isset(self::$UNDOING)) {
            self::$UNDOING = new OrderCheckoutStep('undoing');
        }
        return self::$UNDOING;
    }
    public static function RELEASING(): OrderCheckoutStep
    {
        if (!isset(self::$RELEASING)) {
            self::$RELEASING = new OrderCheckoutStep('releasing');
        }
        return self::$RELEASING;
    }
}
