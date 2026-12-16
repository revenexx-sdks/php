<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LoyaltyProgramWritePeriod implements JsonSerializable
{
    private static LoyaltyProgramWritePeriod $CALENDARYEAR;
    private static LoyaltyProgramWritePeriod $ROLLING12M;
    private static LoyaltyProgramWritePeriod $ANNIVERSARY;
    private static LoyaltyProgramWritePeriod $NEVER;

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

    public static function CALENDARYEAR(): LoyaltyProgramWritePeriod
    {
        if (!isset(self::$CALENDARYEAR)) {
            self::$CALENDARYEAR = new LoyaltyProgramWritePeriod('calendar_year');
        }
        return self::$CALENDARYEAR;
    }
    public static function ROLLING12M(): LoyaltyProgramWritePeriod
    {
        if (!isset(self::$ROLLING12M)) {
            self::$ROLLING12M = new LoyaltyProgramWritePeriod('rolling_12m');
        }
        return self::$ROLLING12M;
    }
    public static function ANNIVERSARY(): LoyaltyProgramWritePeriod
    {
        if (!isset(self::$ANNIVERSARY)) {
            self::$ANNIVERSARY = new LoyaltyProgramWritePeriod('anniversary');
        }
        return self::$ANNIVERSARY;
    }
    public static function NEVER(): LoyaltyProgramWritePeriod
    {
        if (!isset(self::$NEVER)) {
            self::$NEVER = new LoyaltyProgramWritePeriod('never');
        }
        return self::$NEVER;
    }
}
