<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpItemChangeDoneWhen implements JsonSerializable
{
    private static HelpItemChangeDoneWhen $TOURCOMPLETED;
    private static HelpItemChangeDoneWhen $ORDERPLACED;
    private static HelpItemChangeDoneWhen $LISTCREATED;
    private static HelpItemChangeDoneWhen $PREPAREDLISTUSED;
    private static HelpItemChangeDoneWhen $COLLEAGUEINVITED;
    private static HelpItemChangeDoneWhen $LISTPREPARED;
    private static HelpItemChangeDoneWhen $ACTEDFORBUYER;
    private static HelpItemChangeDoneWhen $MANUAL;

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

    public static function TOURCOMPLETED(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$TOURCOMPLETED)) {
            self::$TOURCOMPLETED = new HelpItemChangeDoneWhen('tour_completed');
        }
        return self::$TOURCOMPLETED;
    }
    public static function ORDERPLACED(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new HelpItemChangeDoneWhen('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function LISTCREATED(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$LISTCREATED)) {
            self::$LISTCREATED = new HelpItemChangeDoneWhen('list_created');
        }
        return self::$LISTCREATED;
    }
    public static function PREPAREDLISTUSED(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$PREPAREDLISTUSED)) {
            self::$PREPAREDLISTUSED = new HelpItemChangeDoneWhen('prepared_list_used');
        }
        return self::$PREPAREDLISTUSED;
    }
    public static function COLLEAGUEINVITED(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$COLLEAGUEINVITED)) {
            self::$COLLEAGUEINVITED = new HelpItemChangeDoneWhen('colleague_invited');
        }
        return self::$COLLEAGUEINVITED;
    }
    public static function LISTPREPARED(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$LISTPREPARED)) {
            self::$LISTPREPARED = new HelpItemChangeDoneWhen('list_prepared');
        }
        return self::$LISTPREPARED;
    }
    public static function ACTEDFORBUYER(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$ACTEDFORBUYER)) {
            self::$ACTEDFORBUYER = new HelpItemChangeDoneWhen('acted_for_buyer');
        }
        return self::$ACTEDFORBUYER;
    }
    public static function MANUAL(): HelpItemChangeDoneWhen
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new HelpItemChangeDoneWhen('manual');
        }
        return self::$MANUAL;
    }
}
