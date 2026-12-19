<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MyHelpAudience implements JsonSerializable
{
    private static MyHelpAudience $GUEST;
    private static MyHelpAudience $CONTACT;
    private static MyHelpAudience $REP;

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

    public static function GUEST(): MyHelpAudience
    {
        if (!isset(self::$GUEST)) {
            self::$GUEST = new MyHelpAudience('guest');
        }
        return self::$GUEST;
    }
    public static function CONTACT(): MyHelpAudience
    {
        if (!isset(self::$CONTACT)) {
            self::$CONTACT = new MyHelpAudience('contact');
        }
        return self::$CONTACT;
    }
    public static function REP(): MyHelpAudience
    {
        if (!isset(self::$REP)) {
            self::$REP = new MyHelpAudience('rep');
        }
        return self::$REP;
    }
}
