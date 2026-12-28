<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PlatformAccountAddPlatform implements JsonSerializable
{
    private static PlatformAccountAddPlatform $GOOGLEADS;
    private static PlatformAccountAddPlatform $META;
    private static PlatformAccountAddPlatform $LINKEDIN;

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

    public static function GOOGLEADS(): PlatformAccountAddPlatform
    {
        if (!isset(self::$GOOGLEADS)) {
            self::$GOOGLEADS = new PlatformAccountAddPlatform('google_ads');
        }
        return self::$GOOGLEADS;
    }
    public static function META(): PlatformAccountAddPlatform
    {
        if (!isset(self::$META)) {
            self::$META = new PlatformAccountAddPlatform('meta');
        }
        return self::$META;
    }
    public static function LINKEDIN(): PlatformAccountAddPlatform
    {
        if (!isset(self::$LINKEDIN)) {
            self::$LINKEDIN = new PlatformAccountAddPlatform('linkedin');
        }
        return self::$LINKEDIN;
    }
}
