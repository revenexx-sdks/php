<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RecordingPolicyCheckIn implements JsonSerializable
{
    private static RecordingPolicyCheckIn $OFF;
    private static RecordingPolicyCheckIn $TIME;
    private static RecordingPolicyCheckIn $LOCATION;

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

    public static function OFF(): RecordingPolicyCheckIn
    {
        if (!isset(self::$OFF)) {
            self::$OFF = new RecordingPolicyCheckIn('off');
        }
        return self::$OFF;
    }
    public static function TIME(): RecordingPolicyCheckIn
    {
        if (!isset(self::$TIME)) {
            self::$TIME = new RecordingPolicyCheckIn('time');
        }
        return self::$TIME;
    }
    public static function LOCATION(): RecordingPolicyCheckIn
    {
        if (!isset(self::$LOCATION)) {
            self::$LOCATION = new RecordingPolicyCheckIn('location');
        }
        return self::$LOCATION;
    }
}
