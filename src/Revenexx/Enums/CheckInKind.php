<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CheckInKind implements JsonSerializable
{
    private static CheckInKind $ARRIVAL;
    private static CheckInKind $DEPARTURE;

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

    public static function ARRIVAL(): CheckInKind
    {
        if (!isset(self::$ARRIVAL)) {
            self::$ARRIVAL = new CheckInKind('arrival');
        }
        return self::$ARRIVAL;
    }
    public static function DEPARTURE(): CheckInKind
    {
        if (!isset(self::$DEPARTURE)) {
            self::$DEPARTURE = new CheckInKind('departure');
        }
        return self::$DEPARTURE;
    }
}
