<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ActivityCreateKind implements JsonSerializable
{
    private static ActivityCreateKind $NOTE;
    private static ActivityCreateKind $CALL;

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

    public static function NOTE(): ActivityCreateKind
    {
        if (!isset(self::$NOTE)) {
            self::$NOTE = new ActivityCreateKind('note');
        }
        return self::$NOTE;
    }
    public static function CALL(): ActivityCreateKind
    {
        if (!isset(self::$CALL)) {
            self::$CALL = new ActivityCreateKind('call');
        }
        return self::$CALL;
    }
}
