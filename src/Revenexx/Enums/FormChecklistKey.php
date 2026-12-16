<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormChecklistKey implements JsonSerializable
{
    private static FormChecklistKey $FIELDS;
    private static FormChecklistKey $REACH;
    private static FormChecklistKey $CONSENT;
    private static FormChecklistKey $THANKS;
    private static FormChecklistKey $NOTIFY;
    private static FormChecklistKey $STATUS;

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

    public static function FIELDS(): FormChecklistKey
    {
        if (!isset(self::$FIELDS)) {
            self::$FIELDS = new FormChecklistKey('fields');
        }
        return self::$FIELDS;
    }
    public static function REACH(): FormChecklistKey
    {
        if (!isset(self::$REACH)) {
            self::$REACH = new FormChecklistKey('reach');
        }
        return self::$REACH;
    }
    public static function CONSENT(): FormChecklistKey
    {
        if (!isset(self::$CONSENT)) {
            self::$CONSENT = new FormChecklistKey('consent');
        }
        return self::$CONSENT;
    }
    public static function THANKS(): FormChecklistKey
    {
        if (!isset(self::$THANKS)) {
            self::$THANKS = new FormChecklistKey('thanks');
        }
        return self::$THANKS;
    }
    public static function NOTIFY(): FormChecklistKey
    {
        if (!isset(self::$NOTIFY)) {
            self::$NOTIFY = new FormChecklistKey('notify');
        }
        return self::$NOTIFY;
    }
    public static function STATUS(): FormChecklistKey
    {
        if (!isset(self::$STATUS)) {
            self::$STATUS = new FormChecklistKey('status');
        }
        return self::$STATUS;
    }
}
