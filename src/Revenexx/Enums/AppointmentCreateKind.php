<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppointmentCreateKind implements JsonSerializable
{
    private static AppointmentCreateKind $VISIT;
    private static AppointmentCreateKind $CALL;
    private static AppointmentCreateKind $ONLINE;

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

    public static function VISIT(): AppointmentCreateKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new AppointmentCreateKind('visit');
        }
        return self::$VISIT;
    }
    public static function CALL(): AppointmentCreateKind
    {
        if (!isset(self::$CALL)) {
            self::$CALL = new AppointmentCreateKind('call');
        }
        return self::$CALL;
    }
    public static function ONLINE(): AppointmentCreateKind
    {
        if (!isset(self::$ONLINE)) {
            self::$ONLINE = new AppointmentCreateKind('online');
        }
        return self::$ONLINE;
    }
}
