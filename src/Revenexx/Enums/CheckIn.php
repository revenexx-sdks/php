<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CheckIn implements JsonSerializable
{
    private static CheckIn $OFF;
    private static CheckIn $TIME;
    private static CheckIn $LOCATION;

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

    public static function OFF(): CheckIn
    {
        if (!isset(self::$OFF)) {
            self::$OFF = new CheckIn('off');
        }
        return self::$OFF;
    }
    public static function TIME(): CheckIn
    {
        if (!isset(self::$TIME)) {
            self::$TIME = new CheckIn('time');
        }
        return self::$TIME;
    }
    public static function LOCATION(): CheckIn
    {
        if (!isset(self::$LOCATION)) {
            self::$LOCATION = new CheckIn('location');
        }
        return self::$LOCATION;
    }
}
