<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsTasksListOrder implements JsonSerializable
{
    private static VisitsTasksListOrder $DUEATASC;
    private static VisitsTasksListOrder $DUEATDESC;
    private static VisitsTasksListOrder $CREATEDATASC;
    private static VisitsTasksListOrder $CREATEDATDESC;
    private static VisitsTasksListOrder $UPDATEDATASC;
    private static VisitsTasksListOrder $UPDATEDATDESC;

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

    public static function DUEATASC(): VisitsTasksListOrder
    {
        if (!isset(self::$DUEATASC)) {
            self::$DUEATASC = new VisitsTasksListOrder('due_at.asc');
        }
        return self::$DUEATASC;
    }
    public static function DUEATDESC(): VisitsTasksListOrder
    {
        if (!isset(self::$DUEATDESC)) {
            self::$DUEATDESC = new VisitsTasksListOrder('due_at.desc');
        }
        return self::$DUEATDESC;
    }
    public static function CREATEDATASC(): VisitsTasksListOrder
    {
        if (!isset(self::$CREATEDATASC)) {
            self::$CREATEDATASC = new VisitsTasksListOrder('created_at.asc');
        }
        return self::$CREATEDATASC;
    }
    public static function CREATEDATDESC(): VisitsTasksListOrder
    {
        if (!isset(self::$CREATEDATDESC)) {
            self::$CREATEDATDESC = new VisitsTasksListOrder('created_at.desc');
        }
        return self::$CREATEDATDESC;
    }
    public static function UPDATEDATASC(): VisitsTasksListOrder
    {
        if (!isset(self::$UPDATEDATASC)) {
            self::$UPDATEDATASC = new VisitsTasksListOrder('updated_at.asc');
        }
        return self::$UPDATEDATASC;
    }
    public static function UPDATEDATDESC(): VisitsTasksListOrder
    {
        if (!isset(self::$UPDATEDATDESC)) {
            self::$UPDATEDATDESC = new VisitsTasksListOrder('updated_at.desc');
        }
        return self::$UPDATEDATDESC;
    }
}
