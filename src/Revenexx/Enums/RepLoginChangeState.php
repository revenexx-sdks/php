<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepLoginChangeState implements JsonSerializable
{
    private static RepLoginChangeState $BLOCKED;
    private static RepLoginChangeState $ENABLED;
    private static RepLoginChangeState $SHARED;
    private static RepLoginChangeState $UNCHANGED;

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

    public static function BLOCKED(): RepLoginChangeState
    {
        if (!isset(self::$BLOCKED)) {
            self::$BLOCKED = new RepLoginChangeState('blocked');
        }
        return self::$BLOCKED;
    }
    public static function ENABLED(): RepLoginChangeState
    {
        if (!isset(self::$ENABLED)) {
            self::$ENABLED = new RepLoginChangeState('enabled');
        }
        return self::$ENABLED;
    }
    public static function SHARED(): RepLoginChangeState
    {
        if (!isset(self::$SHARED)) {
            self::$SHARED = new RepLoginChangeState('shared');
        }
        return self::$SHARED;
    }
    public static function UNCHANGED(): RepLoginChangeState
    {
        if (!isset(self::$UNCHANGED)) {
            self::$UNCHANGED = new RepLoginChangeState('unchanged');
        }
        return self::$UNCHANGED;
    }
}
