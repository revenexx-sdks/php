<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignAssetDetachedClaim implements JsonSerializable
{
    private static CampaignAssetDetachedClaim $CAMPAIGNREF;
    private static CampaignAssetDetachedClaim $ROWONLY;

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

    public static function CAMPAIGNREF(): CampaignAssetDetachedClaim
    {
        if (!isset(self::$CAMPAIGNREF)) {
            self::$CAMPAIGNREF = new CampaignAssetDetachedClaim('campaign_ref');
        }
        return self::$CAMPAIGNREF;
    }
    public static function ROWONLY(): CampaignAssetDetachedClaim
    {
        if (!isset(self::$ROWONLY)) {
            self::$ROWONLY = new CampaignAssetDetachedClaim('row_only');
        }
        return self::$ROWONLY;
    }
}
