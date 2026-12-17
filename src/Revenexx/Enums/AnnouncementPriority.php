<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementPriority implements JsonSerializable
{
    private static AnnouncementPriority $NORMAL;
    private static AnnouncementPriority $HIGH;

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

    public static function NORMAL(): AnnouncementPriority
    {
        if (!isset(self::$NORMAL)) {
            self::$NORMAL = new AnnouncementPriority('normal');
        }
        return self::$NORMAL;
    }
    public static function HIGH(): AnnouncementPriority
    {
        if (!isset(self::$HIGH)) {
            self::$HIGH = new AnnouncementPriority('high');
        }
        return self::$HIGH;
    }
}
