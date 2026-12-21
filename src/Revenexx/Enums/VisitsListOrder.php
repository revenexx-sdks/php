<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsListOrder implements JsonSerializable
{
    private static VisitsListOrder $VISITDATEASC;
    private static VisitsListOrder $VISITDATEDESC;
    private static VisitsListOrder $CREATEDATASC;
    private static VisitsListOrder $CREATEDATDESC;
    private static VisitsListOrder $UPDATEDATASC;
    private static VisitsListOrder $UPDATEDATDESC;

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

    public static function VISITDATEASC(): VisitsListOrder
    {
        if (!isset(self::$VISITDATEASC)) {
            self::$VISITDATEASC = new VisitsListOrder('visit_date.asc');
        }
        return self::$VISITDATEASC;
    }
    public static function VISITDATEDESC(): VisitsListOrder
    {
        if (!isset(self::$VISITDATEDESC)) {
            self::$VISITDATEDESC = new VisitsListOrder('visit_date.desc');
        }
        return self::$VISITDATEDESC;
    }
    public static function CREATEDATASC(): VisitsListOrder
    {
        if (!isset(self::$CREATEDATASC)) {
            self::$CREATEDATASC = new VisitsListOrder('created_at.asc');
        }
        return self::$CREATEDATASC;
    }
    public static function CREATEDATDESC(): VisitsListOrder
    {
        if (!isset(self::$CREATEDATDESC)) {
            self::$CREATEDATDESC = new VisitsListOrder('created_at.desc');
        }
        return self::$CREATEDATDESC;
    }
    public static function UPDATEDATASC(): VisitsListOrder
    {
        if (!isset(self::$UPDATEDATASC)) {
            self::$UPDATEDATASC = new VisitsListOrder('updated_at.asc');
        }
        return self::$UPDATEDATASC;
    }
    public static function UPDATEDATDESC(): VisitsListOrder
    {
        if (!isset(self::$UPDATEDATDESC)) {
            self::$UPDATEDATDESC = new VisitsListOrder('updated_at.desc');
        }
        return self::$UPDATEDATDESC;
    }
}
