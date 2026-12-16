<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomerGroupTone implements JsonSerializable
{
    private static CustomerGroupTone $NEUTRAL;
    private static CustomerGroupTone $INFO;
    private static CustomerGroupTone $SUCCESS;
    private static CustomerGroupTone $WARNING;
    private static CustomerGroupTone $DANGER;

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

    public static function NEUTRAL(): CustomerGroupTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new CustomerGroupTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): CustomerGroupTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new CustomerGroupTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): CustomerGroupTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new CustomerGroupTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): CustomerGroupTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new CustomerGroupTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): CustomerGroupTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new CustomerGroupTone('danger');
        }
        return self::$DANGER;
    }
}
