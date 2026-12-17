<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReleaseSwitchStatus implements JsonSerializable
{
    private static ReleaseSwitchStatus $RUNNING;
    private static ReleaseSwitchStatus $DONE;
    private static ReleaseSwitchStatus $STOPPED;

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

    public static function RUNNING(): ReleaseSwitchStatus
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new ReleaseSwitchStatus('running');
        }
        return self::$RUNNING;
    }
    public static function DONE(): ReleaseSwitchStatus
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new ReleaseSwitchStatus('done');
        }
        return self::$DONE;
    }
    public static function STOPPED(): ReleaseSwitchStatus
    {
        if (!isset(self::$STOPPED)) {
            self::$STOPPED = new ReleaseSwitchStatus('stopped');
        }
        return self::$STOPPED;
    }
}
