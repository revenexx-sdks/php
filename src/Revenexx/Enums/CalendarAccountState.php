<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CalendarAccountState implements JsonSerializable
{
    private static CalendarAccountState $UNVERIFIED;
    private static CalendarAccountState $VERIFIED;
    private static CalendarAccountState $FAILED;
    private static CalendarAccountState $DISCONNECTED;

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

    public static function UNVERIFIED(): CalendarAccountState
    {
        if (!isset(self::$UNVERIFIED)) {
            self::$UNVERIFIED = new CalendarAccountState('unverified');
        }
        return self::$UNVERIFIED;
    }
    public static function VERIFIED(): CalendarAccountState
    {
        if (!isset(self::$VERIFIED)) {
            self::$VERIFIED = new CalendarAccountState('verified');
        }
        return self::$VERIFIED;
    }
    public static function FAILED(): CalendarAccountState
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new CalendarAccountState('failed');
        }
        return self::$FAILED;
    }
    public static function DISCONNECTED(): CalendarAccountState
    {
        if (!isset(self::$DISCONNECTED)) {
            self::$DISCONNECTED = new CalendarAccountState('disconnected');
        }
        return self::$DISCONNECTED;
    }
}
