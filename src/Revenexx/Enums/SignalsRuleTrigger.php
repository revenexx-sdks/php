<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SignalsRuleTrigger implements JsonSerializable
{
    private static SignalsRuleTrigger $EVENT;
    private static SignalsRuleTrigger $HOURLY;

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

    public static function EVENT(): SignalsRuleTrigger
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new SignalsRuleTrigger('event');
        }
        return self::$EVENT;
    }
    public static function HOURLY(): SignalsRuleTrigger
    {
        if (!isset(self::$HOURLY)) {
            self::$HOURLY = new SignalsRuleTrigger('hourly');
        }
        return self::$HOURLY;
    }
}
