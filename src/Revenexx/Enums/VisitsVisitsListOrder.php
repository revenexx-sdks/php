<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsVisitsListOrder implements JsonSerializable
{
    private static VisitsVisitsListOrder $VISITDATEASC;
    private static VisitsVisitsListOrder $VISITDATEDESC;
    private static VisitsVisitsListOrder $CREATEDATASC;
    private static VisitsVisitsListOrder $CREATEDATDESC;
    private static VisitsVisitsListOrder $UPDATEDATASC;
    private static VisitsVisitsListOrder $UPDATEDATDESC;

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

    public static function VISITDATEASC(): VisitsVisitsListOrder
    {
        if (!isset(self::$VISITDATEASC)) {
            self::$VISITDATEASC = new VisitsVisitsListOrder('visit_date.asc');
        }
        return self::$VISITDATEASC;
    }
    public static function VISITDATEDESC(): VisitsVisitsListOrder
    {
        if (!isset(self::$VISITDATEDESC)) {
            self::$VISITDATEDESC = new VisitsVisitsListOrder('visit_date.desc');
        }
        return self::$VISITDATEDESC;
    }
    public static function CREATEDATASC(): VisitsVisitsListOrder
    {
        if (!isset(self::$CREATEDATASC)) {
            self::$CREATEDATASC = new VisitsVisitsListOrder('created_at.asc');
        }
        return self::$CREATEDATASC;
    }
    public static function CREATEDATDESC(): VisitsVisitsListOrder
    {
        if (!isset(self::$CREATEDATDESC)) {
            self::$CREATEDATDESC = new VisitsVisitsListOrder('created_at.desc');
        }
        return self::$CREATEDATDESC;
    }
    public static function UPDATEDATASC(): VisitsVisitsListOrder
    {
        if (!isset(self::$UPDATEDATASC)) {
            self::$UPDATEDATASC = new VisitsVisitsListOrder('updated_at.asc');
        }
        return self::$UPDATEDATASC;
    }
    public static function UPDATEDATDESC(): VisitsVisitsListOrder
    {
        if (!isset(self::$UPDATEDATDESC)) {
            self::$UPDATEDATDESC = new VisitsVisitsListOrder('updated_at.desc');
        }
        return self::$UPDATEDATDESC;
    }
}
