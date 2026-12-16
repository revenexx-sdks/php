<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignPerformanceModel implements JsonSerializable
{
    private static CampaignPerformanceModel $FIRSTTOUCH;
    private static CampaignPerformanceModel $LASTTOUCH;
    private static CampaignPerformanceModel $LINEAR;
    private static CampaignPerformanceModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): CampaignPerformanceModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new CampaignPerformanceModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): CampaignPerformanceModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new CampaignPerformanceModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): CampaignPerformanceModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new CampaignPerformanceModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): CampaignPerformanceModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new CampaignPerformanceModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
