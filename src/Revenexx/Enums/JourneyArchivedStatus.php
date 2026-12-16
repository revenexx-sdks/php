<?php

namespace Revenexx\Enums;

use JsonSerializable;

class JourneyArchivedStatus implements JsonSerializable
{
    private static JourneyArchivedStatus $DRAFT;
    private static JourneyArchivedStatus $LIVE;
    private static JourneyArchivedStatus $PAUSED;
    private static JourneyArchivedStatus $ARCHIVED;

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

    public static function DRAFT(): JourneyArchivedStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new JourneyArchivedStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function LIVE(): JourneyArchivedStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new JourneyArchivedStatus('live');
        }
        return self::$LIVE;
    }
    public static function PAUSED(): JourneyArchivedStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new JourneyArchivedStatus('paused');
        }
        return self::$PAUSED;
    }
    public static function ARCHIVED(): JourneyArchivedStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new JourneyArchivedStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
