<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DoneWhen implements JsonSerializable
{
    private static DoneWhen $TOURCOMPLETED;
    private static DoneWhen $ORDERPLACED;
    private static DoneWhen $LISTCREATED;
    private static DoneWhen $PREPAREDLISTUSED;
    private static DoneWhen $COLLEAGUEINVITED;
    private static DoneWhen $LISTPREPARED;
    private static DoneWhen $ACTEDFORBUYER;
    private static DoneWhen $MANUAL;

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

    public static function TOURCOMPLETED(): DoneWhen
    {
        if (!isset(self::$TOURCOMPLETED)) {
            self::$TOURCOMPLETED = new DoneWhen('tour_completed');
        }
        return self::$TOURCOMPLETED;
    }
    public static function ORDERPLACED(): DoneWhen
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new DoneWhen('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function LISTCREATED(): DoneWhen
    {
        if (!isset(self::$LISTCREATED)) {
            self::$LISTCREATED = new DoneWhen('list_created');
        }
        return self::$LISTCREATED;
    }
    public static function PREPAREDLISTUSED(): DoneWhen
    {
        if (!isset(self::$PREPAREDLISTUSED)) {
            self::$PREPAREDLISTUSED = new DoneWhen('prepared_list_used');
        }
        return self::$PREPAREDLISTUSED;
    }
    public static function COLLEAGUEINVITED(): DoneWhen
    {
        if (!isset(self::$COLLEAGUEINVITED)) {
            self::$COLLEAGUEINVITED = new DoneWhen('colleague_invited');
        }
        return self::$COLLEAGUEINVITED;
    }
    public static function LISTPREPARED(): DoneWhen
    {
        if (!isset(self::$LISTPREPARED)) {
            self::$LISTPREPARED = new DoneWhen('list_prepared');
        }
        return self::$LISTPREPARED;
    }
    public static function ACTEDFORBUYER(): DoneWhen
    {
        if (!isset(self::$ACTEDFORBUYER)) {
            self::$ACTEDFORBUYER = new DoneWhen('acted_for_buyer');
        }
        return self::$ACTEDFORBUYER;
    }
    public static function MANUAL(): DoneWhen
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new DoneWhen('manual');
        }
        return self::$MANUAL;
    }
}
