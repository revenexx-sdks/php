<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ApplyState implements JsonSerializable
{
    private static ApplyState $PENDING;
    private static ApplyState $RUNNING;
    private static ApplyState $DONE;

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

    public static function PENDING(): ApplyState
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new ApplyState('pending');
        }
        return self::$PENDING;
    }
    public static function RUNNING(): ApplyState
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new ApplyState('running');
        }
        return self::$RUNNING;
    }
    public static function DONE(): ApplyState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new ApplyState('done');
        }
        return self::$DONE;
    }
}
