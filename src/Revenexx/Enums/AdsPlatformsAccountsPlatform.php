<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AdsPlatformsAccountsPlatform implements JsonSerializable
{
    private static AdsPlatformsAccountsPlatform $GOOGLEADS;
    private static AdsPlatformsAccountsPlatform $META;
    private static AdsPlatformsAccountsPlatform $LINKEDIN;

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

    public static function GOOGLEADS(): AdsPlatformsAccountsPlatform
    {
        if (!isset(self::$GOOGLEADS)) {
            self::$GOOGLEADS = new AdsPlatformsAccountsPlatform('google_ads');
        }
        return self::$GOOGLEADS;
    }
    public static function META(): AdsPlatformsAccountsPlatform
    {
        if (!isset(self::$META)) {
            self::$META = new AdsPlatformsAccountsPlatform('meta');
        }
        return self::$META;
    }
    public static function LINKEDIN(): AdsPlatformsAccountsPlatform
    {
        if (!isset(self::$LINKEDIN)) {
            self::$LINKEDIN = new AdsPlatformsAccountsPlatform('linkedin');
        }
        return self::$LINKEDIN;
    }
}
