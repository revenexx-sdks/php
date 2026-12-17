<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsReleasesSwitchesStatus implements JsonSerializable
{
    private static ClassificationsReleasesSwitchesStatus $RUNNING;
    private static ClassificationsReleasesSwitchesStatus $DONE;
    private static ClassificationsReleasesSwitchesStatus $STOPPED;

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

    public static function RUNNING(): ClassificationsReleasesSwitchesStatus
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new ClassificationsReleasesSwitchesStatus('running');
        }
        return self::$RUNNING;
    }
    public static function DONE(): ClassificationsReleasesSwitchesStatus
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new ClassificationsReleasesSwitchesStatus('done');
        }
        return self::$DONE;
    }
    public static function STOPPED(): ClassificationsReleasesSwitchesStatus
    {
        if (!isset(self::$STOPPED)) {
            self::$STOPPED = new ClassificationsReleasesSwitchesStatus('stopped');
        }
        return self::$STOPPED;
    }
}
