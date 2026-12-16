<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksConditionsOs implements JsonSerializable
{
    private static LinksConditionsOs $IOS;
    private static LinksConditionsOs $ANDROID;
    private static LinksConditionsOs $WINDOWS;
    private static LinksConditionsOs $MACOS;
    private static LinksConditionsOs $LINUX;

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

    public static function IOS(): LinksConditionsOs
    {
        if (!isset(self::$IOS)) {
            self::$IOS = new LinksConditionsOs('ios');
        }
        return self::$IOS;
    }
    public static function ANDROID(): LinksConditionsOs
    {
        if (!isset(self::$ANDROID)) {
            self::$ANDROID = new LinksConditionsOs('android');
        }
        return self::$ANDROID;
    }
    public static function WINDOWS(): LinksConditionsOs
    {
        if (!isset(self::$WINDOWS)) {
            self::$WINDOWS = new LinksConditionsOs('windows');
        }
        return self::$WINDOWS;
    }
    public static function MACOS(): LinksConditionsOs
    {
        if (!isset(self::$MACOS)) {
            self::$MACOS = new LinksConditionsOs('macos');
        }
        return self::$MACOS;
    }
    public static function LINUX(): LinksConditionsOs
    {
        if (!isset(self::$LINUX)) {
            self::$LINUX = new LinksConditionsOs('linux');
        }
        return self::$LINUX;
    }
}
