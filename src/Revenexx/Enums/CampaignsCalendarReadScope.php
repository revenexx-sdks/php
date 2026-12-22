<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignsCalendarReadScope implements JsonSerializable
{
    private static CampaignsCalendarReadScope $ALL;
    private static CampaignsCalendarReadScope $CAMPAIGNS;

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

    public static function ALL(): CampaignsCalendarReadScope
    {
        if (!isset(self::$ALL)) {
            self::$ALL = new CampaignsCalendarReadScope('all');
        }
        return self::$ALL;
    }
    public static function CAMPAIGNS(): CampaignsCalendarReadScope
    {
        if (!isset(self::$CAMPAIGNS)) {
            self::$CAMPAIGNS = new CampaignsCalendarReadScope('campaigns');
        }
        return self::$CAMPAIGNS;
    }
}
