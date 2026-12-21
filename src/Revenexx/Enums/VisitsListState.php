<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsListState implements JsonSerializable
{
    private static VisitsListState $OPEN;
    private static VisitsListState $COMPLETED;
    private static VisitsListState $CANCELLED;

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

    public static function OPEN(): VisitsListState
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new VisitsListState('open');
        }
        return self::$OPEN;
    }
    public static function COMPLETED(): VisitsListState
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new VisitsListState('completed');
        }
        return self::$COMPLETED;
    }
    public static function CANCELLED(): VisitsListState
    {
        if (!isset(self::$CANCELLED)) {
            self::$CANCELLED = new VisitsListState('cancelled');
        }
        return self::$CANCELLED;
    }
}
