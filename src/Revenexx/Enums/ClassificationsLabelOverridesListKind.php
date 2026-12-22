<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsLabelOverridesListKind implements JsonSerializable
{
    private static ClassificationsLabelOverridesListKind $CLASS_;
    private static ClassificationsLabelOverridesListKind $FEATURE;
    private static ClassificationsLabelOverridesListKind $VALUE;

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

    public static function CLASS_(): ClassificationsLabelOverridesListKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsLabelOverridesListKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsLabelOverridesListKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsLabelOverridesListKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsLabelOverridesListKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsLabelOverridesListKind('value');
        }
        return self::$VALUE;
    }
}
