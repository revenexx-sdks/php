<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpItemWriteDoneWhen implements JsonSerializable
{
    private static HelpItemWriteDoneWhen $TOURCOMPLETED;
    private static HelpItemWriteDoneWhen $ORDERPLACED;
    private static HelpItemWriteDoneWhen $LISTCREATED;
    private static HelpItemWriteDoneWhen $PREPAREDLISTUSED;
    private static HelpItemWriteDoneWhen $COLLEAGUEINVITED;
    private static HelpItemWriteDoneWhen $LISTPREPARED;
    private static HelpItemWriteDoneWhen $ACTEDFORBUYER;
    private static HelpItemWriteDoneWhen $MANUAL;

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

    public static function TOURCOMPLETED(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$TOURCOMPLETED)) {
            self::$TOURCOMPLETED = new HelpItemWriteDoneWhen('tour_completed');
        }
        return self::$TOURCOMPLETED;
    }
    public static function ORDERPLACED(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new HelpItemWriteDoneWhen('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function LISTCREATED(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$LISTCREATED)) {
            self::$LISTCREATED = new HelpItemWriteDoneWhen('list_created');
        }
        return self::$LISTCREATED;
    }
    public static function PREPAREDLISTUSED(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$PREPAREDLISTUSED)) {
            self::$PREPAREDLISTUSED = new HelpItemWriteDoneWhen('prepared_list_used');
        }
        return self::$PREPAREDLISTUSED;
    }
    public static function COLLEAGUEINVITED(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$COLLEAGUEINVITED)) {
            self::$COLLEAGUEINVITED = new HelpItemWriteDoneWhen('colleague_invited');
        }
        return self::$COLLEAGUEINVITED;
    }
    public static function LISTPREPARED(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$LISTPREPARED)) {
            self::$LISTPREPARED = new HelpItemWriteDoneWhen('list_prepared');
        }
        return self::$LISTPREPARED;
    }
    public static function ACTEDFORBUYER(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$ACTEDFORBUYER)) {
            self::$ACTEDFORBUYER = new HelpItemWriteDoneWhen('acted_for_buyer');
        }
        return self::$ACTEDFORBUYER;
    }
    public static function MANUAL(): HelpItemWriteDoneWhen
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new HelpItemWriteDoneWhen('manual');
        }
        return self::$MANUAL;
    }
}
