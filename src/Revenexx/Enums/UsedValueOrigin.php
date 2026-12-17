<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UsedValueOrigin implements JsonSerializable
{
    private static UsedValueOrigin $STANDARD;
    private static UsedValueOrigin $OWN;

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

    public static function STANDARD(): UsedValueOrigin
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new UsedValueOrigin('standard');
        }
        return self::$STANDARD;
    }
    public static function OWN(): UsedValueOrigin
    {
        if (!isset(self::$OWN)) {
            self::$OWN = new UsedValueOrigin('own');
        }
        return self::$OWN;
    }
}
