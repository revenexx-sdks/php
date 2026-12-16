<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignPatchAttributionModel implements JsonSerializable
{
    private static CampaignPatchAttributionModel $FIRSTTOUCH;
    private static CampaignPatchAttributionModel $LASTTOUCH;
    private static CampaignPatchAttributionModel $LINEAR;
    private static CampaignPatchAttributionModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): CampaignPatchAttributionModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new CampaignPatchAttributionModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): CampaignPatchAttributionModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new CampaignPatchAttributionModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): CampaignPatchAttributionModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new CampaignPatchAttributionModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): CampaignPatchAttributionModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new CampaignPatchAttributionModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
