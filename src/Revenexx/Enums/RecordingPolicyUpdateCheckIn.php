<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RecordingPolicyUpdateCheckIn implements JsonSerializable
{
    private static RecordingPolicyUpdateCheckIn $OFF;
    private static RecordingPolicyUpdateCheckIn $TIME;
    private static RecordingPolicyUpdateCheckIn $LOCATION;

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

    public static function OFF(): RecordingPolicyUpdateCheckIn
    {
        if (!isset(self::$OFF)) {
            self::$OFF = new RecordingPolicyUpdateCheckIn('off');
        }
        return self::$OFF;
    }
    public static function TIME(): RecordingPolicyUpdateCheckIn
    {
        if (!isset(self::$TIME)) {
            self::$TIME = new RecordingPolicyUpdateCheckIn('time');
        }
        return self::$TIME;
    }
    public static function LOCATION(): RecordingPolicyUpdateCheckIn
    {
        if (!isset(self::$LOCATION)) {
            self::$LOCATION = new RecordingPolicyUpdateCheckIn('location');
        }
        return self::$LOCATION;
    }
}
