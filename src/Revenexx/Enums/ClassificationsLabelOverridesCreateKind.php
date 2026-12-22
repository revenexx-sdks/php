<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsLabelOverridesCreateKind implements JsonSerializable
{
    private static ClassificationsLabelOverridesCreateKind $CLASS_;
    private static ClassificationsLabelOverridesCreateKind $FEATURE;
    private static ClassificationsLabelOverridesCreateKind $VALUE;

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

    public static function CLASS_(): ClassificationsLabelOverridesCreateKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsLabelOverridesCreateKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsLabelOverridesCreateKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsLabelOverridesCreateKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsLabelOverridesCreateKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsLabelOverridesCreateKind('value');
        }
        return self::$VALUE;
    }
}
