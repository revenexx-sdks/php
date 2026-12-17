<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RecordingPolicyUpdateOnSwitchOff implements JsonSerializable
{
    private static RecordingPolicyUpdateOnSwitchOff $KEEP;
    private static RecordingPolicyUpdateOnSwitchOff $DELETE;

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

    public static function KEEP(): RecordingPolicyUpdateOnSwitchOff
    {
        if (!isset(self::$KEEP)) {
            self::$KEEP = new RecordingPolicyUpdateOnSwitchOff('keep');
        }
        return self::$KEEP;
    }
    public static function DELETE(): RecordingPolicyUpdateOnSwitchOff
    {
        if (!isset(self::$DELETE)) {
            self::$DELETE = new RecordingPolicyUpdateOnSwitchOff('delete');
        }
        return self::$DELETE;
    }
}
