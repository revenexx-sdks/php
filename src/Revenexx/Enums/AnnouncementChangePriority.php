<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementChangePriority implements JsonSerializable
{
    private static AnnouncementChangePriority $NORMAL;
    private static AnnouncementChangePriority $HIGH;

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

    public static function NORMAL(): AnnouncementChangePriority
    {
        if (!isset(self::$NORMAL)) {
            self::$NORMAL = new AnnouncementChangePriority('normal');
        }
        return self::$NORMAL;
    }
    public static function HIGH(): AnnouncementChangePriority
    {
        if (!isset(self::$HIGH)) {
            self::$HIGH = new AnnouncementChangePriority('high');
        }
        return self::$HIGH;
    }
}
