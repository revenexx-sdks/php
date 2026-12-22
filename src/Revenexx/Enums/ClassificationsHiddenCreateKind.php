<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsHiddenCreateKind implements JsonSerializable
{
    private static ClassificationsHiddenCreateKind $CLASS_;
    private static ClassificationsHiddenCreateKind $FEATURE;
    private static ClassificationsHiddenCreateKind $VALUE;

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

    public static function CLASS_(): ClassificationsHiddenCreateKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsHiddenCreateKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsHiddenCreateKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsHiddenCreateKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsHiddenCreateKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsHiddenCreateKind('value');
        }
        return self::$VALUE;
    }
}
