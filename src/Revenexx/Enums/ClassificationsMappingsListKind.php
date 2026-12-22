<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsMappingsListKind implements JsonSerializable
{
    private static ClassificationsMappingsListKind $CLASS_;
    private static ClassificationsMappingsListKind $FEATURE;
    private static ClassificationsMappingsListKind $VALUE;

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

    public static function CLASS_(): ClassificationsMappingsListKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsMappingsListKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsMappingsListKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsMappingsListKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsMappingsListKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsMappingsListKind('value');
        }
        return self::$VALUE;
    }
}
