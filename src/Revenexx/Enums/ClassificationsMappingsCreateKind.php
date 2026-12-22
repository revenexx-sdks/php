<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsMappingsCreateKind implements JsonSerializable
{
    private static ClassificationsMappingsCreateKind $CLASS_;
    private static ClassificationsMappingsCreateKind $FEATURE;
    private static ClassificationsMappingsCreateKind $VALUE;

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

    public static function CLASS_(): ClassificationsMappingsCreateKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsMappingsCreateKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsMappingsCreateKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsMappingsCreateKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsMappingsCreateKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsMappingsCreateKind('value');
        }
        return self::$VALUE;
    }
}
