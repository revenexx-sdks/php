<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LoyaltyProgramPeriod implements JsonSerializable
{
    private static LoyaltyProgramPeriod $CALENDARYEAR;
    private static LoyaltyProgramPeriod $ROLLING12M;
    private static LoyaltyProgramPeriod $ANNIVERSARY;
    private static LoyaltyProgramPeriod $NEVER;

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

    public static function CALENDARYEAR(): LoyaltyProgramPeriod
    {
        if (!isset(self::$CALENDARYEAR)) {
            self::$CALENDARYEAR = new LoyaltyProgramPeriod('calendar_year');
        }
        return self::$CALENDARYEAR;
    }
    public static function ROLLING12M(): LoyaltyProgramPeriod
    {
        if (!isset(self::$ROLLING12M)) {
            self::$ROLLING12M = new LoyaltyProgramPeriod('rolling_12m');
        }
        return self::$ROLLING12M;
    }
    public static function ANNIVERSARY(): LoyaltyProgramPeriod
    {
        if (!isset(self::$ANNIVERSARY)) {
            self::$ANNIVERSARY = new LoyaltyProgramPeriod('anniversary');
        }
        return self::$ANNIVERSARY;
    }
    public static function NEVER(): LoyaltyProgramPeriod
    {
        if (!isset(self::$NEVER)) {
            self::$NEVER = new LoyaltyProgramPeriod('never');
        }
        return self::$NEVER;
    }
}
