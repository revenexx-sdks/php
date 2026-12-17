<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementWritePurpose implements JsonSerializable
{
    private static AnnouncementWritePurpose $SERVICE;
    private static AnnouncementWritePurpose $MARKETING;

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

    public static function SERVICE(): AnnouncementWritePurpose
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new AnnouncementWritePurpose('service');
        }
        return self::$SERVICE;
    }
    public static function MARKETING(): AnnouncementWritePurpose
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new AnnouncementWritePurpose('marketing');
        }
        return self::$MARKETING;
    }
}
