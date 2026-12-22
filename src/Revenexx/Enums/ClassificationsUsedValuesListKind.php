<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsUsedValuesListKind implements JsonSerializable
{
    private static ClassificationsUsedValuesListKind $CLASS_;
    private static ClassificationsUsedValuesListKind $FEATURE;
    private static ClassificationsUsedValuesListKind $VALUE;
    private static ClassificationsUsedValuesListKind $UNIT;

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

    public static function CLASS_(): ClassificationsUsedValuesListKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsUsedValuesListKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsUsedValuesListKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsUsedValuesListKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsUsedValuesListKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsUsedValuesListKind('value');
        }
        return self::$VALUE;
    }
    public static function UNIT(): ClassificationsUsedValuesListKind
    {
        if (!isset(self::$UNIT)) {
            self::$UNIT = new ClassificationsUsedValuesListKind('unit');
        }
        return self::$UNIT;
    }
}
