<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignAssetDetachedAssetApp implements JsonSerializable
{
    private static CampaignAssetDetachedAssetApp $PROMOTIONS;
    private static CampaignAssetDetachedAssetApp $MAILINGS;
    private static CampaignAssetDetachedAssetApp $JOURNEYS;
    private static CampaignAssetDetachedAssetApp $FORMS;
    private static CampaignAssetDetachedAssetApp $PAGES;
    private static CampaignAssetDetachedAssetApp $ADS;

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

    public static function PROMOTIONS(): CampaignAssetDetachedAssetApp
    {
        if (!isset(self::$PROMOTIONS)) {
            self::$PROMOTIONS = new CampaignAssetDetachedAssetApp('promotions');
        }
        return self::$PROMOTIONS;
    }
    public static function MAILINGS(): CampaignAssetDetachedAssetApp
    {
        if (!isset(self::$MAILINGS)) {
            self::$MAILINGS = new CampaignAssetDetachedAssetApp('mailings');
        }
        return self::$MAILINGS;
    }
    public static function JOURNEYS(): CampaignAssetDetachedAssetApp
    {
        if (!isset(self::$JOURNEYS)) {
            self::$JOURNEYS = new CampaignAssetDetachedAssetApp('journeys');
        }
        return self::$JOURNEYS;
    }
    public static function FORMS(): CampaignAssetDetachedAssetApp
    {
        if (!isset(self::$FORMS)) {
            self::$FORMS = new CampaignAssetDetachedAssetApp('forms');
        }
        return self::$FORMS;
    }
    public static function PAGES(): CampaignAssetDetachedAssetApp
    {
        if (!isset(self::$PAGES)) {
            self::$PAGES = new CampaignAssetDetachedAssetApp('pages');
        }
        return self::$PAGES;
    }
    public static function ADS(): CampaignAssetDetachedAssetApp
    {
        if (!isset(self::$ADS)) {
            self::$ADS = new CampaignAssetDetachedAssetApp('ads');
        }
        return self::$ADS;
    }
}
