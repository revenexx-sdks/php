<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsActivitiesListOrder implements JsonSerializable
{
    private static VisitsActivitiesListOrder $OCCURREDATASC;
    private static VisitsActivitiesListOrder $OCCURREDATDESC;
    private static VisitsActivitiesListOrder $CREATEDATASC;
    private static VisitsActivitiesListOrder $CREATEDATDESC;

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

    public static function OCCURREDATASC(): VisitsActivitiesListOrder
    {
        if (!isset(self::$OCCURREDATASC)) {
            self::$OCCURREDATASC = new VisitsActivitiesListOrder('occurred_at.asc');
        }
        return self::$OCCURREDATASC;
    }
    public static function OCCURREDATDESC(): VisitsActivitiesListOrder
    {
        if (!isset(self::$OCCURREDATDESC)) {
            self::$OCCURREDATDESC = new VisitsActivitiesListOrder('occurred_at.desc');
        }
        return self::$OCCURREDATDESC;
    }
    public static function CREATEDATASC(): VisitsActivitiesListOrder
    {
        if (!isset(self::$CREATEDATASC)) {
            self::$CREATEDATASC = new VisitsActivitiesListOrder('created_at.asc');
        }
        return self::$CREATEDATASC;
    }
    public static function CREATEDATDESC(): VisitsActivitiesListOrder
    {
        if (!isset(self::$CREATEDATDESC)) {
            self::$CREATEDATDESC = new VisitsActivitiesListOrder('created_at.desc');
        }
        return self::$CREATEDATDESC;
    }
}
