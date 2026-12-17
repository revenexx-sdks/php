<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppointmentUpdateKind implements JsonSerializable
{
    private static AppointmentUpdateKind $VISIT;
    private static AppointmentUpdateKind $CALL;
    private static AppointmentUpdateKind $ONLINE;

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

    public static function VISIT(): AppointmentUpdateKind
    {
        if (!isset(self::$VISIT)) {
            self::$VISIT = new AppointmentUpdateKind('visit');
        }
        return self::$VISIT;
    }
    public static function CALL(): AppointmentUpdateKind
    {
        if (!isset(self::$CALL)) {
            self::$CALL = new AppointmentUpdateKind('call');
        }
        return self::$CALL;
    }
    public static function ONLINE(): AppointmentUpdateKind
    {
        if (!isset(self::$ONLINE)) {
            self::$ONLINE = new AppointmentUpdateKind('online');
        }
        return self::$ONLINE;
    }
}
