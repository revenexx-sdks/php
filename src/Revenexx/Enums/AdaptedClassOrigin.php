<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AdaptedClassOrigin implements JsonSerializable
{
    private static AdaptedClassOrigin $STANDARD;
    private static AdaptedClassOrigin $OWN;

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

    public static function STANDARD(): AdaptedClassOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new AdaptedClassOrigin('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): AdaptedClassOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new AdaptedClassOrigin('own');
        }
        return self::$OWN;
    }
}
