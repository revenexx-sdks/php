<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomFeatureOrigin implements JsonSerializable
{
    private static CustomFeatureOrigin $OWN;
    private static CustomFeatureOrigin $STANDARD;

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

    public static function OWN(): CustomFeatureOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new CustomFeatureOrigin('own');
        }
        return self::$OWN;
    }
    public static function STANDARD(): CustomFeatureOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new CustomFeatureOrigin('standard');
        }
        return self::$STANDARD;
    }
}
