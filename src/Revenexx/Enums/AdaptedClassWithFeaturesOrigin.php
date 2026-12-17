<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AdaptedClassWithFeaturesOrigin implements JsonSerializable
{
    private static AdaptedClassWithFeaturesOrigin $STANDARD;
    private static AdaptedClassWithFeaturesOrigin $OWN;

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

    public static function STANDARD(): AdaptedClassWithFeaturesOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new AdaptedClassWithFeaturesOrigin('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): AdaptedClassWithFeaturesOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new AdaptedClassWithFeaturesOrigin('own');
        }
        return self::$OWN;
    }
}
