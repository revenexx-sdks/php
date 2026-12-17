<?php

namespace Revenexx\Enums;

use JsonSerializable;

class NewsAnnouncementsListKind implements JsonSerializable
{
    private static NewsAnnouncementsListKind $ANNOUNCEMENT;
    private static NewsAnnouncementsListKind $MESSAGE;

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

    public static function ANNOUNCEMENT(): NewsAnnouncementsListKind
    {
        if (!isset(self::$ANNOUNCEMENT)) {
            self::$ANNOUNCEMENT = new NewsAnnouncementsListKind('announcement');
        }
        return self::$ANNOUNCEMENT;
    }
    public static function MESSAGE(): NewsAnnouncementsListKind
    {
        if (!isset(self::$MESSAGE)) {
            self::$MESSAGE = new NewsAnnouncementsListKind('message');
        }
        return self::$MESSAGE;
    }
}
