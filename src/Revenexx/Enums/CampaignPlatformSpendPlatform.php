<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignPlatformSpendPlatform implements JsonSerializable
{
    private static CampaignPlatformSpendPlatform $META;
    private static CampaignPlatformSpendPlatform $GOOGLEADS;
    private static CampaignPlatformSpendPlatform $LINKEDIN;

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

    public static function META(): CampaignPlatformSpendPlatform
    {
        if (!isset(self::$META)) {
            self::$META = new CampaignPlatformSpendPlatform('meta');
        }
        return self::$META;
    }
    public static function GOOGLEADS(): CampaignPlatformSpendPlatform
    {
        if (!isset(self::$GOOGLEADS)) {
            self::$GOOGLEADS = new CampaignPlatformSpendPlatform('google_ads');
        }
        return self::$GOOGLEADS;
    }
    public static function LINKEDIN(): CampaignPlatformSpendPlatform
    {
        if (!isset(self::$LINKEDIN)) {
            self::$LINKEDIN = new CampaignPlatformSpendPlatform('linkedin');
        }
        return self::$LINKEDIN;
    }
}
