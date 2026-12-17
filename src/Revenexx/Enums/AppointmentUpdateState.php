<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppointmentUpdateState implements JsonSerializable
{
    private static AppointmentUpdateState $PLANNED;
    private static AppointmentUpdateState $CONFIRMED;
    private static AppointmentUpdateState $MISSED;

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

    public static function PLANNED(): AppointmentUpdateState
    {
        if (!isset(self::$PLANNED)) {
            self::$PLANNED = new AppointmentUpdateState('planned');
        }
        return self::$PLANNED;
    }
    public static function CONFIRMED(): AppointmentUpdateState
    {
        if (!isset(self::$CONFIRMED)) {
            self::$CONFIRMED = new AppointmentUpdateState('confirmed');
        }
        return self::$CONFIRMED;
    }
    public static function MISSED(): AppointmentUpdateState
    {
        if (!isset(self::$MISSED)) {
            self::$MISSED = new AppointmentUpdateState('missed');
        }
        return self::$MISSED;
    }
}
