<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RecordingPolicyOnSwitchOff implements JsonSerializable
{
    private static RecordingPolicyOnSwitchOff $KEEP;
    private static RecordingPolicyOnSwitchOff $DELETE;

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

    public static function KEEP(): RecordingPolicyOnSwitchOff
    {
        if (!isset(self::$KEEP)) {
            self::$KEEP = new RecordingPolicyOnSwitchOff('keep');
        }
        return self::$KEEP;
    }
    public static function DELETE(): RecordingPolicyOnSwitchOff
    {
        if (!isset(self::$DELETE)) {
            self::$DELETE = new RecordingPolicyOnSwitchOff('delete');
        }
        return self::$DELETE;
    }
}
