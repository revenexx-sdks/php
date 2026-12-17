<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsSystemsOptionsKind implements JsonSerializable
{
    private static ClassificationsSystemsOptionsKind $CLASS_;
    private static ClassificationsSystemsOptionsKind $FEATURE;
    private static ClassificationsSystemsOptionsKind $VALUE;
    private static ClassificationsSystemsOptionsKind $UNIT;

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

    public static function CLASS_(): ClassificationsSystemsOptionsKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new ClassificationsSystemsOptionsKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): ClassificationsSystemsOptionsKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new ClassificationsSystemsOptionsKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): ClassificationsSystemsOptionsKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new ClassificationsSystemsOptionsKind('value');
        }
        return self::$VALUE;
    }
    public static function UNIT(): ClassificationsSystemsOptionsKind
    {
        if (!isset(self::$UNIT)) {
            self::$UNIT = new ClassificationsSystemsOptionsKind('unit');
        }
        return self::$UNIT;
    }
}
