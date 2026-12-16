<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomerGroupUpdateRequestTone implements JsonSerializable
{
    private static CustomerGroupUpdateRequestTone $NEUTRAL;
    private static CustomerGroupUpdateRequestTone $INFO;
    private static CustomerGroupUpdateRequestTone $SUCCESS;
    private static CustomerGroupUpdateRequestTone $WARNING;
    private static CustomerGroupUpdateRequestTone $DANGER;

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

    public static function NEUTRAL(): CustomerGroupUpdateRequestTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new CustomerGroupUpdateRequestTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): CustomerGroupUpdateRequestTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new CustomerGroupUpdateRequestTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): CustomerGroupUpdateRequestTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new CustomerGroupUpdateRequestTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): CustomerGroupUpdateRequestTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new CustomerGroupUpdateRequestTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): CustomerGroupUpdateRequestTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new CustomerGroupUpdateRequestTone('danger');
        }
        return self::$DANGER;
    }
}
