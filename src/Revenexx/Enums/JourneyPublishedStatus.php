<?php

namespace Revenexx\Enums;

use JsonSerializable;

class JourneyPublishedStatus implements JsonSerializable
{
    private static JourneyPublishedStatus $DRAFT;
    private static JourneyPublishedStatus $LIVE;
    private static JourneyPublishedStatus $PAUSED;
    private static JourneyPublishedStatus $ARCHIVED;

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

    public static function DRAFT(): JourneyPublishedStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new JourneyPublishedStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function LIVE(): JourneyPublishedStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new JourneyPublishedStatus('live');
        }
        return self::$LIVE;
    }
    public static function PAUSED(): JourneyPublishedStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new JourneyPublishedStatus('paused');
        }
        return self::$PAUSED;
    }
    public static function ARCHIVED(): JourneyPublishedStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new JourneyPublishedStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
