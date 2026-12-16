<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignAttributionModel implements JsonSerializable
{
    private static CampaignAttributionModel $FIRSTTOUCH;
    private static CampaignAttributionModel $LASTTOUCH;
    private static CampaignAttributionModel $LINEAR;
    private static CampaignAttributionModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): CampaignAttributionModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new CampaignAttributionModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): CampaignAttributionModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new CampaignAttributionModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): CampaignAttributionModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new CampaignAttributionModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): CampaignAttributionModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new CampaignAttributionModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
