<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UsedValueKind implements JsonSerializable
{
    private static UsedValueKind $CLASS_;
    private static UsedValueKind $FEATURE;
    private static UsedValueKind $VALUE;
    private static UsedValueKind $UNIT;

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

    public static function CLASS_(): UsedValueKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new UsedValueKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): UsedValueKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new UsedValueKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): UsedValueKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new UsedValueKind('value');
        }
        return self::$VALUE;
    }
    public static function UNIT(): UsedValueKind
    {
        if (!isset(self::$UNIT)) {
            self::$UNIT = new UsedValueKind('unit');
        }
        return self::$UNIT;
    }
}
