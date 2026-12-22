<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsCustomFeaturesListDataType implements JsonSerializable
{
    private static ClassificationsCustomFeaturesListDataType $SELECT;
    private static ClassificationsCustomFeaturesListDataType $NUMBER;
    private static ClassificationsCustomFeaturesListDataType $RANGE;
    private static ClassificationsCustomFeaturesListDataType $BOOLEAN;
    private static ClassificationsCustomFeaturesListDataType $TEXT;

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

    public static function SELECT(): ClassificationsCustomFeaturesListDataType
    {
        if (!isset(self::$SELECT)) {
            self::$SELECT = new ClassificationsCustomFeaturesListDataType('select');
        }
        return self::$SELECT;
    }
    public static function NUMBER(): ClassificationsCustomFeaturesListDataType
    {
        if (!isset(self::$NUMBER)) {
            self::$NUMBER = new ClassificationsCustomFeaturesListDataType('number');
        }
        return self::$NUMBER;
    }
    public static function RANGE(): ClassificationsCustomFeaturesListDataType
    {
        if (!isset(self::$RANGE)) {
            self::$RANGE = new ClassificationsCustomFeaturesListDataType('range');
        }
        return self::$RANGE;
    }
    public static function BOOLEAN(): ClassificationsCustomFeaturesListDataType
    {
        if (!isset(self::$BOOLEAN)) {
            self::$BOOLEAN = new ClassificationsCustomFeaturesListDataType('boolean');
        }
        return self::$BOOLEAN;
    }
    public static function TEXT(): ClassificationsCustomFeaturesListDataType
    {
        if (!isset(self::$TEXT)) {
            self::$TEXT = new ClassificationsCustomFeaturesListDataType('text');
        }
        return self::$TEXT;
    }
}
