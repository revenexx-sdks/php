<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomFeatureDataType implements JsonSerializable
{
    private static CustomFeatureDataType $SELECT;
    private static CustomFeatureDataType $NUMBER;
    private static CustomFeatureDataType $RANGE;
    private static CustomFeatureDataType $BOOLEAN;
    private static CustomFeatureDataType $TEXT;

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

    public static function SELECT(): CustomFeatureDataType
    {
        if (!isset(self::$SELECT)) {
            self::$SELECT = new CustomFeatureDataType('select');
        }
        return self::$SELECT;
    }
    public static function NUMBER(): CustomFeatureDataType
    {
        if (!isset(self::$NUMBER)) {
            self::$NUMBER = new CustomFeatureDataType('number');
        }
        return self::$NUMBER;
    }
    public static function RANGE(): CustomFeatureDataType
    {
        if (!isset(self::$RANGE)) {
            self::$RANGE = new CustomFeatureDataType('range');
        }
        return self::$RANGE;
    }
    public static function BOOLEAN(): CustomFeatureDataType
    {
        if (!isset(self::$BOOLEAN)) {
            self::$BOOLEAN = new CustomFeatureDataType('boolean');
        }
        return self::$BOOLEAN;
    }
    public static function TEXT(): CustomFeatureDataType
    {
        if (!isset(self::$TEXT)) {
            self::$TEXT = new CustomFeatureDataType('text');
        }
        return self::$TEXT;
    }
}
