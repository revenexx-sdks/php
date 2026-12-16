<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AttributionModel implements JsonSerializable
{
    private static AttributionModel $FIRSTTOUCH;
    private static AttributionModel $LASTTOUCH;
    private static AttributionModel $LINEAR;
    private static AttributionModel $TIMEDECAY;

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

    public static function FIRSTTOUCH(): AttributionModel
    {
        if (!isset(self::$FIRSTTOUCH)) {
            self::$FIRSTTOUCH = new AttributionModel('first_touch');
        }
        return self::$FIRSTTOUCH;
    }
    public static function LASTTOUCH(): AttributionModel
    {
        if (!isset(self::$LASTTOUCH)) {
            self::$LASTTOUCH = new AttributionModel('last_touch');
        }
        return self::$LASTTOUCH;
    }
    public static function LINEAR(): AttributionModel
    {
        if (!isset(self::$LINEAR)) {
            self::$LINEAR = new AttributionModel('linear');
        }
        return self::$LINEAR;
    }
    public static function TIMEDECAY(): AttributionModel
    {
        if (!isset(self::$TIMEDECAY)) {
            self::$TIMEDECAY = new AttributionModel('time_decay');
        }
        return self::$TIMEDECAY;
    }
}
