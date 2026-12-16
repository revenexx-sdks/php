<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignWriteAttributionModel implements JsonSerializable
{
    private static CampaignWriteAttributionModel $FIRSTTOUCH;
    private static CampaignWriteAttributionModel $LASTTOUCH;
    private static CampaignWriteAttributionModel $LINEAR;
    private static CampaignWriteAttributionModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): CampaignWriteAttributionModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new CampaignWriteAttributionModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): CampaignWriteAttributionModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new CampaignWriteAttributionModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): CampaignWriteAttributionModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new CampaignWriteAttributionModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): CampaignWriteAttributionModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new CampaignWriteAttributionModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
