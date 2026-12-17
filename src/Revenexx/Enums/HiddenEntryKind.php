<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HiddenEntryKind implements JsonSerializable
{
    private static HiddenEntryKind $CLASS_;
    private static HiddenEntryKind $FEATURE;
    private static HiddenEntryKind $VALUE;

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

    public static function CLASS_(): HiddenEntryKind
    {
        if (!isset(self::$CLASS_)) {
            self::$CLASS_ = new HiddenEntryKind('class');
        }
        return self::$CLASS_;
    }
    public static function FEATURE(): HiddenEntryKind
    {
        if (!isset(self::$FEATURE)) {
            self::$FEATURE = new HiddenEntryKind('feature');
        }
        return self::$FEATURE;
    }
    public static function VALUE(): HiddenEntryKind
    {
        if (!isset(self::$VALUE)) {
            self::$VALUE = new HiddenEntryKind('value');
        }
        return self::$VALUE;
    }
}
