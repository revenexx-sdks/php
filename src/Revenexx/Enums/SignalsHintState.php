<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SignalsHintState implements JsonSerializable
{
    private static SignalsHintState $OPEN;
    private static SignalsHintState $SNOOZED;
    private static SignalsHintState $DONE;
    private static SignalsHintState $DISMISSED;
    private static SignalsHintState $RESOLVED;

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

    public static function OPEN(): SignalsHintState
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new SignalsHintState('open');
        }
        return self::$OPEN;
    }
    public static function SNOOZED(): SignalsHintState
    {
        if (!isset(self::$SNOOZED)) {
            self::$SNOOZED = new SignalsHintState('snoozed');
        }
        return self::$SNOOZED;
    }
    public static function DONE(): SignalsHintState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new SignalsHintState('done');
        }
        return self::$DONE;
    }
    public static function DISMISSED(): SignalsHintState
    {
        if (!isset(self::$DISMISSED)) {
            self::$DISMISSED = new SignalsHintState('dismissed');
        }
        return self::$DISMISSED;
    }
    public static function RESOLVED(): SignalsHintState
    {
        if (!isset(self::$RESOLVED)) {
            self::$RESOLVED = new SignalsHintState('resolved');
        }
        return self::$RESOLVED;
    }
}
