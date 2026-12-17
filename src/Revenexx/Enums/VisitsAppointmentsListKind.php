<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsAppointmentsListKind implements JsonSerializable
{
    private static VisitsAppointmentsListKind $VISIT;
    private static VisitsAppointmentsListKind $CALL;
    private static VisitsAppointmentsListKind $ONLINE;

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

    public static function VISIT(): VisitsAppointmentsListKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new VisitsAppointmentsListKind('visit');
        }
        return self::$VISIT;
    }
    public static function CALL(): VisitsAppointmentsListKind
    {
        if (!isset(self::$CALL)) {
            self::$CALL = new VisitsAppointmentsListKind('call');
        }
        return self::$CALL;
    }
    public static function ONLINE(): VisitsAppointmentsListKind
    {
        if (!isset(self::$ONLINE)) {
            self::$ONLINE = new VisitsAppointmentsListKind('online');
        }
        return self::$ONLINE;
    }
}
