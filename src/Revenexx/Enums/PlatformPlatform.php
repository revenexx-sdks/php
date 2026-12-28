<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PlatformPlatform implements JsonSerializable
{
    private static PlatformPlatform $GOOGLEADS;
    private static PlatformPlatform $META;
    private static PlatformPlatform $LINKEDIN;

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

    public static function GOOGLEADS(): PlatformPlatform
    {
        if (!isset(self::$GOOGLEADS)) {
            self::$GOOGLEADS = new PlatformPlatform('google_ads');
        }
        return self::$GOOGLEADS;
    }
    public static function META(): PlatformPlatform
    {
        if (!isset(self::$META)) {
            self::$META = new PlatformPlatform('meta');
        }
        return self::$META;
    }
    public static function LINKEDIN(): PlatformPlatform
    {
        if (!isset(self::$LINKEDIN)) {
            self::$LINKEDIN = new PlatformPlatform('linkedin');
        }
        return self::$LINKEDIN;
    }
}
