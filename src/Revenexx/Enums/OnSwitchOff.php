<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OnSwitchOff implements JsonSerializable
{
    private static OnSwitchOff $KEEP;
    private static OnSwitchOff $DELETE;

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

    public static function KEEP(): OnSwitchOff
    {
        if (!isset(self::$KEEP)) {
            self::$KEEP = new OnSwitchOff('keep');
        }
        return self::$KEEP;
    }
    public static function DELETE(): OnSwitchOff
    {
        if (!isset(self::$DELETE)) {
            self::$DELETE = new OnSwitchOff('delete');
        }
        return self::$DELETE;
    }
}
