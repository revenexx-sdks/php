<?php

namespace Revenexx\Enums;

use JsonSerializable;

class NewsAnnouncementsListPurpose implements JsonSerializable
{
    private static NewsAnnouncementsListPurpose $SERVICE;
    private static NewsAnnouncementsListPurpose $MARKETING;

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

    public static function SERVICE(): NewsAnnouncementsListPurpose
    {
        if (!isset(self::$SERVICE)) {
            self::$SERVICE = new NewsAnnouncementsListPurpose('service');
        }
        return self::$SERVICE;
    }
    public static function MARKETING(): NewsAnnouncementsListPurpose
    {
        if (!isset(self::$MARKETING)) {
            self::$MARKETING = new NewsAnnouncementsListPurpose('marketing');
        }
        return self::$MARKETING;
    }
}
