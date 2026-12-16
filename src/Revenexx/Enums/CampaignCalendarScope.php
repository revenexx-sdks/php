<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignCalendarScope implements JsonSerializable
{
    private static CampaignCalendarScope $ALL;
    private static CampaignCalendarScope $CAMPAIGNS;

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

    public static function ALL(): CampaignCalendarScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new CampaignCalendarScope('all');
        }
        return self::$ALL;
    }
    public static function CAMPAIGNS(): CampaignCalendarScope
    {
        if (!isset(self::$CAMPAIGNS)) {
            self::$CAMPAIGNS = new CampaignCalendarScope('campaigns');
        }
        return self::$CAMPAIGNS;
    }
}
