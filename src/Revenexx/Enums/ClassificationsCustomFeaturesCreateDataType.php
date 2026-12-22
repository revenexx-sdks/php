<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsCustomFeaturesCreateDataType implements JsonSerializable
{
    private static ClassificationsCustomFeaturesCreateDataType $SELECT;
    private static ClassificationsCustomFeaturesCreateDataType $NUMBER;
    private static ClassificationsCustomFeaturesCreateDataType $RANGE;
    private static ClassificationsCustomFeaturesCreateDataType $BOOLEAN;
    private static ClassificationsCustomFeaturesCreateDataType $TEXT;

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

    public static function SELECT(): ClassificationsCustomFeaturesCreateDataType
    {
        if (!isset(self::$SELECT)) {
            self::$SELECT = new ClassificationsCustomFeaturesCreateDataType('select');
        }
        return self::$SELECT;
    }
    public static function NUMBER(): ClassificationsCustomFeaturesCreateDataType
    {
        if (!isset(self::$NUMBER)) {
            self::$NUMBER = new ClassificationsCustomFeaturesCreateDataType('number');
        }
        return self::$NUMBER;
    }
    public static function RANGE(): ClassificationsCustomFeaturesCreateDataType
    {
        if (!isset(self::$RANGE)) {
            self::$RANGE = new ClassificationsCustomFeaturesCreateDataType('range');
        }
        return self::$RANGE;
    }
    public static function BOOLEAN(): ClassificationsCustomFeaturesCreateDataType
    {
        if (!isset(self::$BOOLEAN)) {
            self::$BOOLEAN = new ClassificationsCustomFeaturesCreateDataType('boolean');
        }
        return self::$BOOLEAN;
    }
    public static function TEXT(): ClassificationsCustomFeaturesCreateDataType
    {
        if (!isset(self::$TEXT)) {
            self::$TEXT = new ClassificationsCustomFeaturesCreateDataType('text');
        }
        return self::$TEXT;
    }
}
