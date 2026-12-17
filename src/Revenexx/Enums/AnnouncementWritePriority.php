<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementWritePriority implements JsonSerializable
{
    private static AnnouncementWritePriority $NORMAL;
    private static AnnouncementWritePriority $HIGH;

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

    public static function NORMAL(): AnnouncementWritePriority
    {
        if (!isset(self::$NORMAL)) {
            self::$NORMAL = new AnnouncementWritePriority('normal');
        }
        return self::$NORMAL;
    }
    public static function HIGH(): AnnouncementWritePriority
    {
        if (!isset(self::$HIGH)) {
            self::$HIGH = new AnnouncementWritePriority('high');
        }
        return self::$HIGH;
    }
}
