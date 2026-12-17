<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitState implements JsonSerializable
{
    private static VisitState $OPEN;
    private static VisitState $COMPLETED;
    private static VisitState $CANCELLED;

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

    public static function OPEN(): VisitState
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new VisitState('open');
        }
        return self::$OPEN;
    }
    public static function COMPLETED(): VisitState
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new VisitState('completed');
        }
        return self::$COMPLETED;
    }
    public static function CANCELLED(): VisitState
    {
        if (!isset(self::$CANCELLED)) {
            self::$CANCELLED = new VisitState('cancelled');
        }
        return self::$CANCELLED;
    }
}
