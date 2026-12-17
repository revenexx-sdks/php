<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CheckInMethod implements JsonSerializable
{
    private static CheckInMethod $TIME;
    private static CheckInMethod $LOCATION;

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

    public static function TIME(): CheckInMethod
    {
        if (!isset(self::$TIME)) {
            self::$TIME = new CheckInMethod('time');
        }
        return self::$TIME;
    }
    public static function LOCATION(): CheckInMethod
    {
        if (!isset(self::$LOCATION)) {
            self::$LOCATION = new CheckInMethod('location');
        }
        return self::$LOCATION;
    }
}
