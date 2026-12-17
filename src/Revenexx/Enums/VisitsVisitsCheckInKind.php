<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsVisitsCheckInKind implements JsonSerializable
{
    private static VisitsVisitsCheckInKind $ARRIVAL;
    private static VisitsVisitsCheckInKind $DEPARTURE;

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

    public static function ARRIVAL(): VisitsVisitsCheckInKind
    {
        if (!isset(self::$ARRIVAL)) {
            self::$ARRIVAL = new VisitsVisitsCheckInKind('arrival');
        }
        return self::$ARRIVAL;
    }
    public static function DEPARTURE(): VisitsVisitsCheckInKind
    {
        if (!isset(self::$DEPARTURE)) {
            self::$DEPARTURE = new VisitsVisitsCheckInKind('departure');
        }
        return self::$DEPARTURE;
    }
}
