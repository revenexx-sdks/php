<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsAppointmentsListState implements JsonSerializable
{
    private static VisitsAppointmentsListState $PLANNED;
    private static VisitsAppointmentsListState $CONFIRMED;
    private static VisitsAppointmentsListState $DONE;
    private static VisitsAppointmentsListState $CANCELLED;
    private static VisitsAppointmentsListState $MISSED;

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

    public static function PLANNED(): VisitsAppointmentsListState
    {
        if (!isset(self::$PLANNED)) {
            self::$PLANNED = new VisitsAppointmentsListState('planned');
        }
        return self::$PLANNED;
    }
    public static function CONFIRMED(): VisitsAppointmentsListState
    {
        if (!isset(self::$CONFIRMED)) {
            self::$CONFIRMED = new VisitsAppointmentsListState('confirmed');
        }
        return self::$CONFIRMED;
    }
    public static function DONE(): VisitsAppointmentsListState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new VisitsAppointmentsListState('done');
        }
        return self::$DONE;
    }
    public static function CANCELLED(): VisitsAppointmentsListState
    {
        if (!isset(self::$CANCELLED)) {
            self::$CANCELLED = new VisitsAppointmentsListState('cancelled');
        }
        return self::$CANCELLED;
    }
    public static function MISSED(): VisitsAppointmentsListState
    {
        if (!isset(self::$MISSED)) {
            self::$MISSED = new VisitsAppointmentsListState('missed');
        }
        return self::$MISSED;
    }
}
