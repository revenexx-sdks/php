<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationsReleaseSwitchStatus implements JsonSerializable
{
    private static ClassificationsReleaseSwitchStatus $RUNNING;
    private static ClassificationsReleaseSwitchStatus $DONE;
    private static ClassificationsReleaseSwitchStatus $STOPPED;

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

    public static function RUNNING(): ClassificationsReleaseSwitchStatus
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new ClassificationsReleaseSwitchStatus('running');
        }
        return self::$RUNNING;
    }
    public static function DONE(): ClassificationsReleaseSwitchStatus
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new ClassificationsReleaseSwitchStatus('done');
        }
        return self::$DONE;
    }
    public static function STOPPED(): ClassificationsReleaseSwitchStatus
    {
        if (!isset(self::$STOPPED)) {
            self::$STOPPED = new ClassificationsReleaseSwitchStatus('stopped');
        }
        return self::$STOPPED;
    }
}
