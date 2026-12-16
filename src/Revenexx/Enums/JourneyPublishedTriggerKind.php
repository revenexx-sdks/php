<?php

namespace Revenexx\Enums;

use JsonSerializable;

class JourneyPublishedTriggerKind implements JsonSerializable
{
    private static JourneyPublishedTriggerKind $EVENT;
    private static JourneyPublishedTriggerKind $AUDIENCEJOIN;
    private static JourneyPublishedTriggerKind $LIFECYCLESTAGE;
    private static JourneyPublishedTriggerKind $DATEFIELD;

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

    public static function EVENT(): JourneyPublishedTriggerKind
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new JourneyPublishedTriggerKind('event');
        }
        return self::$EVENT;
    }
    public static function AUDIENCEJOIN(): JourneyPublishedTriggerKind
    {
        if (!isset(self::$AUDIENCEJOIN)) {
            self::$AUDIENCEJOIN = new JourneyPublishedTriggerKind('audience_join');
        }
        return self::$AUDIENCEJOIN;
    }
    public static function LIFECYCLESTAGE(): JourneyPublishedTriggerKind
    {
        if (!isset(self::$LIFECYCLESTAGE)) {
            self::$LIFECYCLESTAGE = new JourneyPublishedTriggerKind('lifecycle_stage');
        }
        return self::$LIFECYCLESTAGE;
    }
    public static function DATEFIELD(): JourneyPublishedTriggerKind
    {
        if (!isset(self::$DATEFIELD)) {
            self::$DATEFIELD = new JourneyPublishedTriggerKind('date_field');
        }
        return self::$DATEFIELD;
    }
}
