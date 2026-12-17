<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MappingKind implements JsonSerializable
{
    private static MappingKind $CLASS_;
    private static MappingKind $FEATURE;
    private static MappingKind $VALUE;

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

    public static function CLASS_(): MappingKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new MappingKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): MappingKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new MappingKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): MappingKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new MappingKind('value');
        }
        return self::$VALUE;
    }
}
