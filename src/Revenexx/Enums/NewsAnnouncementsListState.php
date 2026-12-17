<?php

namespace Revenexx\Enums;

use JsonSerializable;

class NewsAnnouncementsListState implements JsonSerializable
{
    private static NewsAnnouncementsListState $DRAFT;
    private static NewsAnnouncementsListState $SCHEDULED;
    private static NewsAnnouncementsListState $AWAITINGRELEASE;
    private static NewsAnnouncementsListState $PUBLISHED;
    private static NewsAnnouncementsListState $WITHDRAWN;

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

    public static function DRAFT(): NewsAnnouncementsListState
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new NewsAnnouncementsListState('draft');
        }
        return self::$DRAFT;
    }
    public static function SCHEDULED(): NewsAnnouncementsListState
    {
        if (!isset(self::$SCHEDULED)) {
            self::$SCHEDULED = new NewsAnnouncementsListState('scheduled');
        }
        return self::$SCHEDULED;
    }
    public static function AWAITINGRELEASE(): NewsAnnouncementsListState
    {
        if (!isset(self::$AWAITINGRELEASE)) {
            self::$AWAITINGRELEASE = new NewsAnnouncementsListState('awaiting_release');
        }
        return self::$AWAITINGRELEASE;
    }
    public static function PUBLISHED(): NewsAnnouncementsListState
    {
        if (!isset(self::$PUBLISHED)) {
            self::$PUBLISHED = new NewsAnnouncementsListState('published');
        }
        return self::$PUBLISHED;
    }
    public static function WITHDRAWN(): NewsAnnouncementsListState
    {
        if (!isset(self::$WITHDRAWN)) {
            self::$WITHDRAWN = new NewsAnnouncementsListState('withdrawn');
        }
        return self::$WITHDRAWN;
    }
}
