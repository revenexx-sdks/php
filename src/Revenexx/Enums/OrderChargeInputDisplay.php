<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderChargeInputDisplay implements JsonSerializable
{
    private static OrderChargeInputDisplay $INCLUDED;
    private static OrderChargeInputDisplay $OWNLINE;
    private static OrderChargeInputDisplay $NOTE;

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

    public static function INCLUDED(): OrderChargeInputDisplay
    {
        if (!isset(self::$INCLUDED)) {
            self::$INCLUDED = new OrderChargeInputDisplay('included');
        }
        return self::$INCLUDED;
    }
    public static function OWNLINE(): OrderChargeInputDisplay
    {
        if (!isset(self::$OWNLINE)) {
            self::$OWNLINE = new OrderChargeInputDisplay('own_line');
        }
        return self::$OWNLINE;
    }
    public static function NOTE(): OrderChargeInputDisplay
    {
        if (!isset(self::$NOTE)) {
            self::$NOTE = new OrderChargeInputDisplay('note');
        }
        return self::$NOTE;
    }
}
