<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VisitsTasksListSource implements JsonSerializable
{
    private static VisitsTasksListSource $MANUAL;
    private static VisitsTasksListSource $TIMELINE;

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

    public static function MANUAL(): VisitsTasksListSource
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new VisitsTasksListSource('manual');
        }
        return self::$MANUAL;
    }
    public static function TIMELINE(): VisitsTasksListSource
    {
        if (!isset(self::$TIMELINE)) {
            self::$TIMELINE = new VisitsTasksListSource('timeline');
        }
        return self::$TIMELINE;
    }
}
