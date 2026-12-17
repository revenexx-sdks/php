<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AdaptedClassWithFeaturesLabelSource implements JsonSerializable
{
    private static AdaptedClassWithFeaturesLabelSource $STANDARD;
    private static AdaptedClassWithFeaturesLabelSource $OWN;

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

    public static function STANDARD(): AdaptedClassWithFeaturesLabelSource
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new AdaptedClassWithFeaturesLabelSource('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): AdaptedClassWithFeaturesLabelSource
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new AdaptedClassWithFeaturesLabelSource('own');
        }
        return self::$OWN;
    }
}
