<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsAppointmentsUpdateState implements JsonSerializable
{
    private static VisitsAppointmentsUpdateState $PLANNED;
    private static VisitsAppointmentsUpdateState $CONFIRMED;
    private static VisitsAppointmentsUpdateState $MISSED;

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

    public static function PLANNED(): VisitsAppointmentsUpdateState
    {
        if (!isset(self::$PLANNED)) {
            self::$PLANNED = new VisitsAppointmentsUpdateState('planned');
        }
        return self::$PLANNED;
    }
    public static function CONFIRMED(): VisitsAppointmentsUpdateState
    {
        if (!isset(self::$CONFIRMED)) {
            self::$CONFIRMED = new VisitsAppointmentsUpdateState('confirmed');
        }
        return self::$CONFIRMED;
    }
    public static function MISSED(): VisitsAppointmentsUpdateState
    {
        if (!isset(self::$MISSED)) {
            self::$MISSED = new VisitsAppointmentsUpdateState('missed');
        }
        return self::$MISSED;
    }
}
