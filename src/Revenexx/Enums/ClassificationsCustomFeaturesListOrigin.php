<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsCustomFeaturesListOrigin implements JsonSerializable
{
    private static ClassificationsCustomFeaturesListOrigin $OWN;
    private static ClassificationsCustomFeaturesListOrigin $STANDARD;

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

    public static function OWN(): ClassificationsCustomFeaturesListOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new ClassificationsCustomFeaturesListOrigin('own');
        }
        return self::$OWN;
    }
    public static function STANDARD(): ClassificationsCustomFeaturesListOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new ClassificationsCustomFeaturesListOrigin('standard');
        }
        return self::$STANDARD;
    }
}
