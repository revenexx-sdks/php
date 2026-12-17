<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SignalsOpenHintState implements JsonSerializable
{
    private static SignalsOpenHintState $OPEN;
    private static SignalsOpenHintState $SNOOZED;
    private static SignalsOpenHintState $DONE;
    private static SignalsOpenHintState $DISMISSED;
    private static SignalsOpenHintState $RESOLVED;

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

    public static function OPEN(): SignalsOpenHintState
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new SignalsOpenHintState('open');
        }
        return self::$OPEN;
    }
    public static function SNOOZED(): SignalsOpenHintState
    {
        if (!isset(self::$SNOOZED)) {
            self::$SNOOZED = new SignalsOpenHintState('snoozed');
        }
        return self::$SNOOZED;
    }
    public static function DONE(): SignalsOpenHintState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new SignalsOpenHintState('done');
        }
        return self::$DONE;
    }
    public static function DISMISSED(): SignalsOpenHintState
    {
        if (!isset(self::$DISMISSED)) {
            self::$DISMISSED = new SignalsOpenHintState('dismissed');
        }
        return self::$DISMISSED;
    }
    public static function RESOLVED(): SignalsOpenHintState
    {
        if (!isset(self::$RESOLVED)) {
            self::$RESOLVED = new SignalsOpenHintState('resolved');
        }
        return self::$RESOLVED;
    }
}
