<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppointmentCalendarState implements JsonSerializable
{
    private static AppointmentCalendarState $OFF;
    private static AppointmentCalendarState $PENDING;
    private static AppointmentCalendarState $SYNCED;
    private static AppointmentCalendarState $SKIPPED;
    private static AppointmentCalendarState $FAILED;
    private static AppointmentCalendarState $REMOVED;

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

    public static function OFF(): AppointmentCalendarState
    {
        if (!isset(self::$OFF)) {
            self::$OFF = new AppointmentCalendarState('off');
        }
        return self::$OFF;
    }
    public static function PENDING(): AppointmentCalendarState
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new AppointmentCalendarState('pending');
        }
        return self::$PENDING;
    }
    public static function SYNCED(): AppointmentCalendarState
    {
        if (!isset(self::$SYNCED)) {
            self::$SYNCED = new AppointmentCalendarState('synced');
        }
        return self::$SYNCED;
    }
    public static function SKIPPED(): AppointmentCalendarState
    {
        if (!isset(self::$SKIPPED)) {
            self::$SKIPPED = new AppointmentCalendarState('skipped');
        }
        return self::$SKIPPED;
    }
    public static function FAILED(): AppointmentCalendarState
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new AppointmentCalendarState('failed');
        }
        return self::$FAILED;
    }
    public static function REMOVED(): AppointmentCalendarState
    {
        if (!isset(self::$REMOVED)) {
            self::$REMOVED = new AppointmentCalendarState('removed');
        }
        return self::$REMOVED;
    }
}
