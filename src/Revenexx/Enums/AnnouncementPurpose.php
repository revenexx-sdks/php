<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementPurpose implements JsonSerializable
{
    private static AnnouncementPurpose $SERVICE;
    private static AnnouncementPurpose $MARKETING;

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

    public static function SERVICE(): AnnouncementPurpose
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new AnnouncementPurpose('service');
        }
        return self::$SERVICE;
    }
    public static function MARKETING(): AnnouncementPurpose
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new AnnouncementPurpose('marketing');
        }
        return self::$MARKETING;
    }
}
