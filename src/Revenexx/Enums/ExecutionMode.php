<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ExecutionMode implements JsonSerializable
{
    private static ExecutionMode $ASYNCONLY;
    private static ExecutionMode $SYNCONLY;
    private static ExecutionMode $CALLERDECIDES;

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

    public static function ASYNCONLY(): ExecutionMode
    {
        if (!isset(self::$ASYNCONLY)) {
            self::$ASYNCONLY = new ExecutionMode('async_only');
        }
        return self::$ASYNCONLY;
    }
    public static function SYNCONLY(): ExecutionMode
    {
        if (!isset(self::$SYNCONLY)) {
            self::$SYNCONLY = new ExecutionMode('sync_only');
        }
        return self::$SYNCONLY;
    }
    public static function CALLERDECIDES(): ExecutionMode
    {
        if (!isset(self::$CALLERDECIDES)) {
            self::$CALLERDECIDES = new ExecutionMode('caller_decides');
        }
        return self::$CALLERDECIDES;
    }
}
