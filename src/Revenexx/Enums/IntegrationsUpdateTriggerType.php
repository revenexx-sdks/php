<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsUpdateTriggerType implements JsonSerializable
{
    private static IntegrationsUpdateTriggerType $MANUAL;
    private static IntegrationsUpdateTriggerType $SCHEDULE;
    private static IntegrationsUpdateTriggerType $WEBHOOK;
    private static IntegrationsUpdateTriggerType $EVENT;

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

    public static function MANUAL(): IntegrationsUpdateTriggerType
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new IntegrationsUpdateTriggerType('manual');
        }
        return self::$MANUAL;
    }
    public static function SCHEDULE(): IntegrationsUpdateTriggerType
    {
        if (!isset(self::$SCHEDULE)) {
            self::$SCHEDULE = new IntegrationsUpdateTriggerType('schedule');
        }
        return self::$SCHEDULE;
    }
    public static function WEBHOOK(): IntegrationsUpdateTriggerType
    {
        if (!isset(self::$WEBHOOK)) {
            self::$WEBHOOK = new IntegrationsUpdateTriggerType('webhook');
        }
        return self::$WEBHOOK;
    }
    public static function EVENT(): IntegrationsUpdateTriggerType
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new IntegrationsUpdateTriggerType('event');
        }
        return self::$EVENT;
    }
}
