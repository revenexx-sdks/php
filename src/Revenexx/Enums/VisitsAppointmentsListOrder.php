<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsAppointmentsListOrder implements JsonSerializable
{
    private static VisitsAppointmentsListOrder $STARTSATASC;
    private static VisitsAppointmentsListOrder $STARTSATDESC;
    private static VisitsAppointmentsListOrder $CREATEDATASC;
    private static VisitsAppointmentsListOrder $CREATEDATDESC;
    private static VisitsAppointmentsListOrder $UPDATEDATASC;
    private static VisitsAppointmentsListOrder $UPDATEDATDESC;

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

    public static function STARTSATASC(): VisitsAppointmentsListOrder
    {
        if (!isset(self::$STARTSATASC)) {
            self::$STARTSATASC = new VisitsAppointmentsListOrder('starts_at.asc');
        }
        return self::$STARTSATASC;
    }
    public static function STARTSATDESC(): VisitsAppointmentsListOrder
    {
        if (!isset(self::$STARTSATDESC)) {
            self::$STARTSATDESC = new VisitsAppointmentsListOrder('starts_at.desc');
        }
        return self::$STARTSATDESC;
    }
    public static function CREATEDATASC(): VisitsAppointmentsListOrder
    {
        if (!isset(self::$CREATEDATASC)) {
            self::$CREATEDATASC = new VisitsAppointmentsListOrder('created_at.asc');
        }
        return self::$CREATEDATASC;
    }
    public static function CREATEDATDESC(): VisitsAppointmentsListOrder
    {
        if (!isset(self::$CREATEDATDESC)) {
            self::$CREATEDATDESC = new VisitsAppointmentsListOrder('created_at.desc');
        }
        return self::$CREATEDATDESC;
    }
    public static function UPDATEDATASC(): VisitsAppointmentsListOrder
    {
        if (!isset(self::$UPDATEDATASC)) {
            self::$UPDATEDATASC = new VisitsAppointmentsListOrder('updated_at.asc');
        }
        return self::$UPDATEDATASC;
    }
    public static function UPDATEDATDESC(): VisitsAppointmentsListOrder
    {
        if (!isset(self::$UPDATEDATDESC)) {
            self::$UPDATEDATDESC = new VisitsAppointmentsListOrder('updated_at.desc');
        }
        return self::$UPDATEDATDESC;
    }
}
