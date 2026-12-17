<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementState implements JsonSerializable
{
    private static AnnouncementState $DRAFT;
    private static AnnouncementState $SCHEDULED;
    private static AnnouncementState $AWAITINGRELEASE;
    private static AnnouncementState $PUBLISHED;
    private static AnnouncementState $WITHDRAWN;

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

    public static function DRAFT(): AnnouncementState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new AnnouncementState('draft');
        }
        return self::$DRAFT;
    }
    public static function SCHEDULED(): AnnouncementState
    {
        if (!isset(self::$SCHEDULED)) {
            self::$SCHEDULED = new AnnouncementState('scheduled');
        }
        return self::$SCHEDULED;
    }
    public static function AWAITINGRELEASE(): AnnouncementState
    {
        if (!isset(self::$AWAITINGRELEASE)) {
            self::$AWAITINGRELEASE = new AnnouncementState('awaiting_release');
        }
        return self::$AWAITINGRELEASE;
    }
    public static function PUBLISHED(): AnnouncementState
    {
        if (!isset(self::$PUBLISHED)) {
            self::$PUBLISHED = new AnnouncementState('published');
        }
        return self::$PUBLISHED;
    }
    public static function WITHDRAWN(): AnnouncementState
    {
        if (!isset(self::$WITHDRAWN)) {
            self::$WITHDRAWN = new AnnouncementState('withdrawn');
        }
        return self::$WITHDRAWN;
    }
}
