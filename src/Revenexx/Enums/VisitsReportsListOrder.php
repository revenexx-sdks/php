<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsReportsListOrder implements JsonSerializable
{
    private static VisitsReportsListOrder $CREATEDATASC;
    private static VisitsReportsListOrder $CREATEDATDESC;
    private static VisitsReportsListOrder $UPDATEDATASC;
    private static VisitsReportsListOrder $UPDATEDATDESC;
    private static VisitsReportsListOrder $SUBMITTEDATASC;
    private static VisitsReportsListOrder $SUBMITTEDATDESC;
    private static VisitsReportsListOrder $VISITDATEASC;
    private static VisitsReportsListOrder $VISITDATEDESC;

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

    public static function CREATEDATASC(): VisitsReportsListOrder
    {
        if (!isset(self::$CREATEDATASC)) {
            self::$CREATEDATASC = new VisitsReportsListOrder('created_at.asc');
        }
        return self::$CREATEDATASC;
    }
    public static function CREATEDATDESC(): VisitsReportsListOrder
    {
        if (!isset(self::$CREATEDATDESC)) {
            self::$CREATEDATDESC = new VisitsReportsListOrder('created_at.desc');
        }
        return self::$CREATEDATDESC;
    }
    public static function UPDATEDATASC(): VisitsReportsListOrder
    {
        if (!isset(self::$UPDATEDATASC)) {
            self::$UPDATEDATASC = new VisitsReportsListOrder('updated_at.asc');
        }
        return self::$UPDATEDATASC;
    }
    public static function UPDATEDATDESC(): VisitsReportsListOrder
    {
        if (!isset(self::$UPDATEDATDESC)) {
            self::$UPDATEDATDESC = new VisitsReportsListOrder('updated_at.desc');
        }
        return self::$UPDATEDATDESC;
    }
    public static function SUBMITTEDATASC(): VisitsReportsListOrder
    {
        if (!isset(self::$SUBMITTEDATASC)) {
            self::$SUBMITTEDATASC = new VisitsReportsListOrder('submitted_at.asc');
        }
        return self::$SUBMITTEDATASC;
    }
    public static function SUBMITTEDATDESC(): VisitsReportsListOrder
    {
        if (!isset(self::$SUBMITTEDATDESC)) {
            self::$SUBMITTEDATDESC = new VisitsReportsListOrder('submitted_at.desc');
        }
        return self::$SUBMITTEDATDESC;
    }
    public static function VISITDATEASC(): VisitsReportsListOrder
    {
        if (!isset(self::$VISITDATEASC)) {
            self::$VISITDATEASC = new VisitsReportsListOrder('visit_date.asc');
        }
        return self::$VISITDATEASC;
    }
    public static function VISITDATEDESC(): VisitsReportsListOrder
    {
        if (!isset(self::$VISITDATEDESC)) {
            self::$VISITDATEDESC = new VisitsReportsListOrder('visit_date.desc');
        }
        return self::$VISITDATEDESC;
    }
}
