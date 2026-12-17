<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsVisitsListState implements JsonSerializable
{
    private static VisitsVisitsListState $OPEN;
    private static VisitsVisitsListState $COMPLETED;
    private static VisitsVisitsListState $CANCELLED;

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

    public static function OPEN(): VisitsVisitsListState
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new VisitsVisitsListState('open');
        }
        return self::$OPEN;
    }
    public static function COMPLETED(): VisitsVisitsListState
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new VisitsVisitsListState('completed');
        }
        return self::$COMPLETED;
    }
    public static function CANCELLED(): VisitsVisitsListState
    {
        if (!isset(self::$CANCELLED)) {
            self::$CANCELLED = new VisitsVisitsListState('cancelled');
        }
        return self::$CANCELLED;
    }
}
