<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsCustomFeaturesUpdateDataType implements JsonSerializable
{
    private static ClassificationsCustomFeaturesUpdateDataType $SELECT;
    private static ClassificationsCustomFeaturesUpdateDataType $NUMBER;
    private static ClassificationsCustomFeaturesUpdateDataType $RANGE;
    private static ClassificationsCustomFeaturesUpdateDataType $BOOLEAN;
    private static ClassificationsCustomFeaturesUpdateDataType $TEXT;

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

    public static function SELECT(): ClassificationsCustomFeaturesUpdateDataType
    {
        if (!isset(self::$SELECT)) {
            self::$SELECT = new ClassificationsCustomFeaturesUpdateDataType('select');
        }
        return self::$SELECT;
    }
    public static function NUMBER(): ClassificationsCustomFeaturesUpdateDataType
    {
        if (!isset(self::$NUMBER)) {
            self::$NUMBER = new ClassificationsCustomFeaturesUpdateDataType('number');
        }
        return self::$NUMBER;
    }
    public static function RANGE(): ClassificationsCustomFeaturesUpdateDataType
    {
        if (!isset(self::$RANGE)) {
            self::$RANGE = new ClassificationsCustomFeaturesUpdateDataType('range');
        }
        return self::$RANGE;
    }
    public static function BOOLEAN(): ClassificationsCustomFeaturesUpdateDataType
    {
        if (!isset(self::$BOOLEAN)) {
            self::$BOOLEAN = new ClassificationsCustomFeaturesUpdateDataType('boolean');
        }
        return self::$BOOLEAN;
    }
    public static function TEXT(): ClassificationsCustomFeaturesUpdateDataType
    {
        if (!isset(self::$TEXT)) {
            self::$TEXT = new ClassificationsCustomFeaturesUpdateDataType('text');
        }
        return self::$TEXT;
    }
}
