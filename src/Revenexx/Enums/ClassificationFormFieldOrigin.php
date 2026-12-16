<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationFormFieldOrigin implements JsonSerializable
{
    private static ClassificationFormFieldOrigin $STANDARD;
    private static ClassificationFormFieldOrigin $OWN;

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

    public static function STANDARD(): ClassificationFormFieldOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new ClassificationFormFieldOrigin('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): ClassificationFormFieldOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new ClassificationFormFieldOrigin('own');
        }
        return self::$OWN;
    }
}
