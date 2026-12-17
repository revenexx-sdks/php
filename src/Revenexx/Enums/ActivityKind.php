<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ActivityKind implements JsonSerializable
{
    private static ActivityKind $NOTE;
    private static ActivityKind $CALL;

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

    public static function NOTE(): ActivityKind
    {
        if (!isset(self::$NOTE)) {
            self::$NOTE = new ActivityKind('note');
        }
        return self::$NOTE;
    }
    public static function CALL(): ActivityKind
    {
        if (!isset(self::$CALL)) {
            self::$CALL = new ActivityKind('call');
        }
        return self::$CALL;
    }
}
