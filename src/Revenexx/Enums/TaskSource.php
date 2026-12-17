<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TaskSource implements JsonSerializable
{
    private static TaskSource $MANUAL;
    private static TaskSource $TIMELINE;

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

    public static function MANUAL(): TaskSource
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new TaskSource('manual');
        }
        return self::$MANUAL;
    }
    public static function TIMELINE(): TaskSource
    {
        if (!isset(self::$TIMELINE)) {
            self::$TIMELINE = new TaskSource('timeline');
        }
        return self::$TIMELINE;
    }
}
