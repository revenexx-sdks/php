<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AdsSpendRoasModel implements JsonSerializable
{
    private static AdsSpendRoasModel $FIRSTTOUCH;
    private static AdsSpendRoasModel $LASTTOUCH;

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

    public static function FIRSTTOUCH(): AdsSpendRoasModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new AdsSpendRoasModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): AdsSpendRoasModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new AdsSpendRoasModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
}
