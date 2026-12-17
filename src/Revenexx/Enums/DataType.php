<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DataType implements JsonSerializable
{
    private static DataType $SELECT;
    private static DataType $NUMBER;
    private static DataType $RANGE;
    private static DataType $BOOLEAN;
    private static DataType $TEXT;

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

    public static function SELECT(): DataType
    {
        if (!isset(self::$SELECT)) {
            self::$SELECT = new DataType('select');
        }
        return self::$SELECT;
    }
    public static function NUMBER(): DataType
    {
        if (!isset(self::$NUMBER)) {
            self::$NUMBER = new DataType('number');
        }
        return self::$NUMBER;
    }
    public static function RANGE(): DataType
    {
        if (!isset(self::$RANGE)) {
            self::$RANGE = new DataType('range');
        }
        return self::$RANGE;
    }
    public static function BOOLEAN(): DataType
    {
        if (!isset(self::$BOOLEAN)) {
            self::$BOOLEAN = new DataType('boolean');
        }
        return self::$BOOLEAN;
    }
    public static function TEXT(): DataType
    {
        if (!isset(self::$TEXT)) {
            self::$TEXT = new DataType('text');
        }
        return self::$TEXT;
    }
}
