<?php

namespace Revenexx\Enums;

use JsonSerializable;

class TriggerType implements JsonSerializable
{
    private static TriggerType $MANUAL;
    private static TriggerType $SCHEDULE;
    private static TriggerType $WEBHOOK;
    private static TriggerType $EVENT;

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

    public static function MANUAL(): TriggerType
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new TriggerType('manual');
        }
        return self::$MANUAL;
    }
    public static function SCHEDULE(): TriggerType
    {
        if (!isset(self::$SCHEDULE)) {
            self::$SCHEDULE = new TriggerType('schedule');
        }
        return self::$SCHEDULE;
    }
    public static function WEBHOOK(): TriggerType
    {
        if (!isset(self::$WEBHOOK)) {
            self::$WEBHOOK = new TriggerType('webhook');
        }
        return self::$WEBHOOK;
    }
    public static function EVENT(): TriggerType
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new TriggerType('event');
        }
        return self::$EVENT;
    }
}
