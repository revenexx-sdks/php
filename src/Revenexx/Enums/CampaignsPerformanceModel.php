<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignsPerformanceModel implements JsonSerializable
{
    private static CampaignsPerformanceModel $FIRSTTOUCH;
    private static CampaignsPerformanceModel $LASTTOUCH;
    private static CampaignsPerformanceModel $LINEAR;
    private static CampaignsPerformanceModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): CampaignsPerformanceModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new CampaignsPerformanceModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): CampaignsPerformanceModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new CampaignsPerformanceModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): CampaignsPerformanceModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new CampaignsPerformanceModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): CampaignsPerformanceModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new CampaignsPerformanceModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
