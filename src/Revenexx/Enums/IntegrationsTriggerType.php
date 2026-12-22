<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsTriggerType implements JsonSerializable
{
    private static IntegrationsTriggerType $MANUAL;
    private static IntegrationsTriggerType $SCHEDULE;
    private static IntegrationsTriggerType $WEBHOOK;
    private static IntegrationsTriggerType $EVENT;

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

    public static function MANUAL(): IntegrationsTriggerType
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new IntegrationsTriggerType('manual');
        }
        return self::$MANUAL;
    }
    public static function SCHEDULE(): IntegrationsTriggerType
    {
        if (!isset(self::$SCHEDULE)) {
            self::$SCHEDULE = new IntegrationsTriggerType('schedule');
        }
        return self::$SCHEDULE;
    }
    public static function WEBHOOK(): IntegrationsTriggerType
    {
        if (!isset(self::$WEBHOOK)) {
            self::$WEBHOOK = new IntegrationsTriggerType('webhook');
        }
        return self::$WEBHOOK;
    }
    public static function EVENT(): IntegrationsTriggerType
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new IntegrationsTriggerType('event');
        }
        return self::$EVENT;
    }
}
