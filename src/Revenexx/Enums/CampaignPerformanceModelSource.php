<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignPerformanceModelSource implements JsonSerializable
{
    private static CampaignPerformanceModelSource $REQUEST;
    private static CampaignPerformanceModelSource $CAMPAIGN;
    private static CampaignPerformanceModelSource $TENANT;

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

    public static function REQUEST(): CampaignPerformanceModelSource
    {
        if (!isset(self::$REQUEST)) {
            self::$REQUEST = new CampaignPerformanceModelSource('request');
        }
        return self::$REQUEST;
    }
    public static function CAMPAIGN(): CampaignPerformanceModelSource
    {
        if (!isset(self::$CAMPAIGN)) {
            self::$CAMPAIGN = new CampaignPerformanceModelSource('campaign');
        }
        return self::$CAMPAIGN;
    }
    public static function TENANT(): CampaignPerformanceModelSource
    {
        if (!isset(self::$TENANT)) {
            self::$TENANT = new CampaignPerformanceModelSource('tenant');
        }
        return self::$TENANT;
    }
}
