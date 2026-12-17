<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppointmentState implements JsonSerializable
{
    private static AppointmentState $PLANNED;
    private static AppointmentState $CONFIRMED;
    private static AppointmentState $DONE;
    private static AppointmentState $CANCELLED;
    private static AppointmentState $MISSED;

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

    public static function PLANNED(): AppointmentState
    {
        if (!isset(self::$PLANNED)) {
            self::$PLANNED = new AppointmentState('planned');
        }
        return self::$PLANNED;
    }
    public static function CONFIRMED(): AppointmentState
    {
        if (!isset(self::$CONFIRMED)) {
            self::$CONFIRMED = new AppointmentState('confirmed');
        }
        return self::$CONFIRMED;
    }
    public static function DONE(): AppointmentState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new AppointmentState('done');
        }
        return self::$DONE;
    }
    public static function CANCELLED(): AppointmentState
    {
        if (!isset(self::$CANCELLED)) {
            self::$CANCELLED = new AppointmentState('cancelled');
        }
        return self::$CANCELLED;
    }
    public static function MISSED(): AppointmentState
    {
        if (!isset(self::$MISSED)) {
            self::$MISSED = new AppointmentState('missed');
        }
        return self::$MISSED;
    }
}
