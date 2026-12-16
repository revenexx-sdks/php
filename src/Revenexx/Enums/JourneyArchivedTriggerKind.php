<?php

namespace Revenexx\Enums;

use JsonSerializable;

class JourneyArchivedTriggerKind implements JsonSerializable
{
    private static JourneyArchivedTriggerKind $EVENT;
    private static JourneyArchivedTriggerKind $AUDIENCEJOIN;
    private static JourneyArchivedTriggerKind $LIFECYCLESTAGE;
    private static JourneyArchivedTriggerKind $DATEFIELD;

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

    public static function EVENT(): JourneyArchivedTriggerKind
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new JourneyArchivedTriggerKind('event');
        }
        return self::$EVENT;
    }
    public static function AUDIENCEJOIN(): JourneyArchivedTriggerKind
    {
        if (!isset(self::$AUDIENCEJOIN)) {
            self::$AUDIENCEJOIN = new JourneyArchivedTriggerKind('audience_join');
        }
        return self::$AUDIENCEJOIN;
    }
    public static function LIFECYCLESTAGE(): JourneyArchivedTriggerKind
    {
        if (!isset(self::$LIFECYCLESTAGE)) {
            self::$LIFECYCLESTAGE = new JourneyArchivedTriggerKind('lifecycle_stage');
        }
        return self::$LIFECYCLESTAGE;
    }
    public static function DATEFIELD(): JourneyArchivedTriggerKind
    {
        if (!isset(self::$DATEFIELD)) {
            self::$DATEFIELD = new JourneyArchivedTriggerKind('date_field');
        }
        return self::$DATEFIELD;
    }
}
