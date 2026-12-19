<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpItemDoneWhen implements JsonSerializable
{
    private static HelpItemDoneWhen $TOURCOMPLETED;
    private static HelpItemDoneWhen $ORDERPLACED;
    private static HelpItemDoneWhen $LISTCREATED;
    private static HelpItemDoneWhen $PREPAREDLISTUSED;
    private static HelpItemDoneWhen $COLLEAGUEINVITED;
    private static HelpItemDoneWhen $LISTPREPARED;
    private static HelpItemDoneWhen $ACTEDFORBUYER;
    private static HelpItemDoneWhen $MANUAL;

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

    public static function TOURCOMPLETED(): HelpItemDoneWhen
    {
        if (!isset(self::$TOURCOMPLETED)) {
            self::$TOURCOMPLETED = new HelpItemDoneWhen('tour_completed');
        }
        return self::$TOURCOMPLETED;
    }
    public static function ORDERPLACED(): HelpItemDoneWhen
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new HelpItemDoneWhen('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function LISTCREATED(): HelpItemDoneWhen
    {
        if (!isset(self::$LISTCREATED)) {
            self::$LISTCREATED = new HelpItemDoneWhen('list_created');
        }
        return self::$LISTCREATED;
    }
    public static function PREPAREDLISTUSED(): HelpItemDoneWhen
    {
        if (!isset(self::$PREPAREDLISTUSED)) {
            self::$PREPAREDLISTUSED = new HelpItemDoneWhen('prepared_list_used');
        }
        return self::$PREPAREDLISTUSED;
    }
    public static function COLLEAGUEINVITED(): HelpItemDoneWhen
    {
        if (!isset(self::$COLLEAGUEINVITED)) {
            self::$COLLEAGUEINVITED = new HelpItemDoneWhen('colleague_invited');
        }
        return self::$COLLEAGUEINVITED;
    }
    public static function LISTPREPARED(): HelpItemDoneWhen
    {
        if (!isset(self::$LISTPREPARED)) {
            self::$LISTPREPARED = new HelpItemDoneWhen('list_prepared');
        }
        return self::$LISTPREPARED;
    }
    public static function ACTEDFORBUYER(): HelpItemDoneWhen
    {
        if (!isset(self::$ACTEDFORBUYER)) {
            self::$ACTEDFORBUYER = new HelpItemDoneWhen('acted_for_buyer');
        }
        return self::$ACTEDFORBUYER;
    }
    public static function MANUAL(): HelpItemDoneWhen
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new HelpItemDoneWhen('manual');
        }
        return self::$MANUAL;
    }
}
