<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppointmentKind implements JsonSerializable
{
    private static AppointmentKind $VISIT;
    private static AppointmentKind $CALL;
    private static AppointmentKind $ONLINE;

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

    public static function VISIT(): AppointmentKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new AppointmentKind('visit');
        }
        return self::$VISIT;
    }
    public static function CALL(): AppointmentKind
    {
        if (!isset(self::$CALL)) {
            self::$CALL = new AppointmentKind('call');
        }
        return self::$CALL;
    }
    public static function ONLINE(): AppointmentKind
    {
        if (!isset(self::$ONLINE)) {
            self::$ONLINE = new AppointmentKind('online');
        }
        return self::$ONLINE;
    }
}
