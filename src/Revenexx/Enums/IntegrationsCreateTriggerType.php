<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsCreateTriggerType implements JsonSerializable
{
    private static IntegrationsCreateTriggerType $MANUAL;
    private static IntegrationsCreateTriggerType $SCHEDULE;
    private static IntegrationsCreateTriggerType $WEBHOOK;
    private static IntegrationsCreateTriggerType $EVENT;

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

    public static function MANUAL(): IntegrationsCreateTriggerType
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new IntegrationsCreateTriggerType('manual');
        }
        return self::$MANUAL;
    }
    public static function SCHEDULE(): IntegrationsCreateTriggerType
    {
        if (!isset(self::$SCHEDULE)) {
            self::$SCHEDULE = new IntegrationsCreateTriggerType('schedule');
        }
        return self::$SCHEDULE;
    }
    public static function WEBHOOK(): IntegrationsCreateTriggerType
    {
        if (!isset(self::$WEBHOOK)) {
            self::$WEBHOOK = new IntegrationsCreateTriggerType('webhook');
        }
        return self::$WEBHOOK;
    }
    public static function EVENT(): IntegrationsCreateTriggerType
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new IntegrationsCreateTriggerType('event');
        }
        return self::$EVENT;
    }
}
