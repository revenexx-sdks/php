<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsUsedValuesListOrigin implements JsonSerializable
{
    private static ClassificationsUsedValuesListOrigin $STANDARD;
    private static ClassificationsUsedValuesListOrigin $OWN;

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

    public static function STANDARD(): ClassificationsUsedValuesListOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new ClassificationsUsedValuesListOrigin('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): ClassificationsUsedValuesListOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new ClassificationsUsedValuesListOrigin('own');
        }
        return self::$OWN;
    }
}
