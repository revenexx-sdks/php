<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderChargeInputScope implements JsonSerializable
{
    private static OrderChargeInputScope $LINE;
    private static OrderChargeInputScope $ORDER;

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

    public static function LINE(): OrderChargeInputScope
    {
        if (!isset(self::$LINE)) {
            self::$LINE = new OrderChargeInputScope('line');
        }
        return self::$LINE;
    }
    public static function ORDER(): OrderChargeInputScope
    {
        if (!isset(self::$ORDER)) {
            self::$ORDER = new OrderChargeInputScope('order');
        }
        return self::$ORDER;
    }
}
