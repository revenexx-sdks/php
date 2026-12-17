<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementChangePurpose implements JsonSerializable
{
    private static AnnouncementChangePurpose $SERVICE;
    private static AnnouncementChangePurpose $MARKETING;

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

    public static function SERVICE(): AnnouncementChangePurpose
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new AnnouncementChangePurpose('service');
        }
        return self::$SERVICE;
    }
    public static function MARKETING(): AnnouncementChangePurpose
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new AnnouncementChangePurpose('marketing');
        }
        return self::$MARKETING;
    }
}
