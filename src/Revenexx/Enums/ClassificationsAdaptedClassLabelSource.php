<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsAdaptedClassLabelSource implements JsonSerializable
{
    private static ClassificationsAdaptedClassLabelSource $STANDARD;
    private static ClassificationsAdaptedClassLabelSource $OWN;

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

    public static function STANDARD(): ClassificationsAdaptedClassLabelSource
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new ClassificationsAdaptedClassLabelSource('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): ClassificationsAdaptedClassLabelSource
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new ClassificationsAdaptedClassLabelSource('own');
        }
        return self::$OWN;
    }
}
