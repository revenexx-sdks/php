<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsHiddenListKind implements JsonSerializable
{
    private static ClassificationsHiddenListKind $CLASS_;
    private static ClassificationsHiddenListKind $FEATURE;
    private static ClassificationsHiddenListKind $VALUE;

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

    public static function CLASS_(): ClassificationsHiddenListKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsHiddenListKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsHiddenListKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsHiddenListKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsHiddenListKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsHiddenListKind('value');
        }
        return self::$VALUE;
    }
}
