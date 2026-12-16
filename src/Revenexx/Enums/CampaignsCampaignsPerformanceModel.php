<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignsCampaignsPerformanceModel implements JsonSerializable
{
    private static CampaignsCampaignsPerformanceModel $FIRSTTOUCH;
    private static CampaignsCampaignsPerformanceModel $LASTTOUCH;
    private static CampaignsCampaignsPerformanceModel $LINEAR;
    private static CampaignsCampaignsPerformanceModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): CampaignsCampaignsPerformanceModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new CampaignsCampaignsPerformanceModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): CampaignsCampaignsPerformanceModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new CampaignsCampaignsPerformanceModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): CampaignsCampaignsPerformanceModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new CampaignsCampaignsPerformanceModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): CampaignsCampaignsPerformanceModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new CampaignsCampaignsPerformanceModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
