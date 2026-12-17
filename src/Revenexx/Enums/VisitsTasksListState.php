<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsTasksListState implements JsonSerializable
{
    private static VisitsTasksListState $OPEN;
    private static VisitsTasksListState $DONE;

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

    public static function OPEN(): VisitsTasksListState
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new VisitsTasksListState('open');
        }
        return self::$OPEN;
    }
    public static function DONE(): VisitsTasksListState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new VisitsTasksListState('done');
        }
        return self::$DONE;
    }
}
