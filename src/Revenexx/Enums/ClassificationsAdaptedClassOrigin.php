<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsAdaptedClassOrigin implements JsonSerializable
{
    private static ClassificationsAdaptedClassOrigin $STANDARD;
    private static ClassificationsAdaptedClassOrigin $OWN;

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

    public static function STANDARD(): ClassificationsAdaptedClassOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new ClassificationsAdaptedClassOrigin('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): ClassificationsAdaptedClassOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new ClassificationsAdaptedClassOrigin('own');
        }
        return self::$OWN;
    }
}
