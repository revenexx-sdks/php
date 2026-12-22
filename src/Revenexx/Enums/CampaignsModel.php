<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignsModel implements JsonSerializable
{
    private static CampaignsModel $FIRSTTOUCH;
    private static CampaignsModel $LASTTOUCH;
    private static CampaignsModel $LINEAR;
    private static CampaignsModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): CampaignsModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new CampaignsModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): CampaignsModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new CampaignsModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): CampaignsModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new CampaignsModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): CampaignsModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new CampaignsModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
