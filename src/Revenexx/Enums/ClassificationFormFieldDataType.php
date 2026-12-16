<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationFormFieldDataType implements JsonSerializable
{
    private static ClassificationFormFieldDataType $SELECT;
    private static ClassificationFormFieldDataType $NUMBER;
    private static ClassificationFormFieldDataType $RANGE;
    private static ClassificationFormFieldDataType $BOOLEAN;
    private static ClassificationFormFieldDataType $TEXT;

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

    public static function SELECT(): ClassificationFormFieldDataType
    {
        if (!isset(self::$SELECT)) {
            self::$SELECT = new ClassificationFormFieldDataType('select');
        }
        return self::$SELECT;
    }
    public static function NUMBER(): ClassificationFormFieldDataType
    {
        if (!isset(self::$NUMBER)) {
            self::$NUMBER = new ClassificationFormFieldDataType('number');
        }
        return self::$NUMBER;
    }
    public static function RANGE(): ClassificationFormFieldDataType
    {
        if (!isset(self::$RANGE)) {
            self::$RANGE = new ClassificationFormFieldDataType('range');
        }
        return self::$RANGE;
    }
    public static function BOOLEAN(): ClassificationFormFieldDataType
    {
        if (!isset(self::$BOOLEAN)) {
            self::$BOOLEAN = new ClassificationFormFieldDataType('boolean');
        }
        return self::$BOOLEAN;
    }
    public static function TEXT(): ClassificationFormFieldDataType
    {
        if (!isset(self::$TEXT)) {
            self::$TEXT = new ClassificationFormFieldDataType('text');
        }
        return self::$TEXT;
    }
}
