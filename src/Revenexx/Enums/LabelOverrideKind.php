<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LabelOverrideKind implements JsonSerializable
{
    private static LabelOverrideKind $CLASS_;
    private static LabelOverrideKind $FEATURE;
    private static LabelOverrideKind $VALUE;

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

    public static function CLASS_(): LabelOverrideKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new LabelOverrideKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): LabelOverrideKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new LabelOverrideKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): LabelOverrideKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new LabelOverrideKind('value');
        }
        return self::$VALUE;
    }
}
