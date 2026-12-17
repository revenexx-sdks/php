<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TaskState implements JsonSerializable
{
    private static TaskState $OPEN;
    private static TaskState $DONE;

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

    public static function OPEN(): TaskState
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new TaskState('open');
        }
        return self::$OPEN;
    }
    public static function DONE(): TaskState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new TaskState('done');
        }
        return self::$DONE;
    }
}
