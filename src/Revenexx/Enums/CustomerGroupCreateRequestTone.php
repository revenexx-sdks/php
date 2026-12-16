<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomerGroupCreateRequestTone implements JsonSerializable
{
    private static CustomerGroupCreateRequestTone $NEUTRAL;
    private static CustomerGroupCreateRequestTone $INFO;
    private static CustomerGroupCreateRequestTone $SUCCESS;
    private static CustomerGroupCreateRequestTone $WARNING;
    private static CustomerGroupCreateRequestTone $DANGER;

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

    public static function NEUTRAL(): CustomerGroupCreateRequestTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new CustomerGroupCreateRequestTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): CustomerGroupCreateRequestTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new CustomerGroupCreateRequestTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): CustomerGroupCreateRequestTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new CustomerGroupCreateRequestTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): CustomerGroupCreateRequestTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new CustomerGroupCreateRequestTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): CustomerGroupCreateRequestTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new CustomerGroupCreateRequestTone('danger');
        }
        return self::$DANGER;
    }
}
