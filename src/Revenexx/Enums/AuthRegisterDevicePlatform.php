<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AuthRegisterDevicePlatform implements JsonSerializable
{
    private static AuthRegisterDevicePlatform $IOS;
    private static AuthRegisterDevicePlatform $ANDROID;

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

    public static function IOS(): AuthRegisterDevicePlatform
    {
        if (!isset(self::$IOS)) {
            self::$IOS = new AuthRegisterDevicePlatform('ios');
        }
        return self::$IOS;
    }
    public static function ANDROID(): AuthRegisterDevicePlatform
    {
        if (!isset(self::$ANDROID)) {
            self::$ANDROID = new AuthRegisterDevicePlatform('android');
        }
        return self::$ANDROID;
    }
}
