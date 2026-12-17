<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsCheckInKind implements JsonSerializable
{
    private static VisitsCheckInKind $ARRIVAL;
    private static VisitsCheckInKind $DEPARTURE;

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

    public static function ARRIVAL(): VisitsCheckInKind
    {
        if (!isset(self::$ARRIVAL)) {
            self::$ARRIVAL = new VisitsCheckInKind('arrival');
        }
        return self::$ARRIVAL;
    }
    public static function DEPARTURE(): VisitsCheckInKind
    {
        if (!isset(self::$DEPARTURE)) {
            self::$DEPARTURE = new VisitsCheckInKind('departure');
        }
        return self::$DEPARTURE;
    }
}
