<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementKind implements JsonSerializable
{
    private static AnnouncementKind $ANNOUNCEMENT;
    private static AnnouncementKind $MESSAGE;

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

    public static function ANNOUNCEMENT(): AnnouncementKind
    {
        if (!isset(self::$ANNOUNCEMENT)) {
            self::$ANNOUNCEMENT = new AnnouncementKind('announcement');
        }
        return self::$ANNOUNCEMENT;
    }
    public static function MESSAGE(): AnnouncementKind
    {
        if (!isset(self::$MESSAGE)) {
            self::$MESSAGE = new AnnouncementKind('message');
        }
        return self::$MESSAGE;
    }
}
