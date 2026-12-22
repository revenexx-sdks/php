<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LoyaltyProgramsNearNextTierOrder implements JsonSerializable
{
    private static LoyaltyProgramsNearNextTierOrder $GAP;
    private static LoyaltyProgramsNearNextTierOrder $GAPASC;
    private static LoyaltyProgramsNearNextTierOrder $GAPDESC;
    private static LoyaltyProgramsNearNextTierOrder $FIGURE;
    private static LoyaltyProgramsNearNextTierOrder $FIGUREASC;
    private static LoyaltyProgramsNearNextTierOrder $FIGUREDESC;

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

    public static function GAP(): LoyaltyProgramsNearNextTierOrder
    {
        if (!isset(self::$GAP)) {
            self::$GAP = new LoyaltyProgramsNearNextTierOrder('gap');
        }
        return self::$GAP;
    }
    public static function GAPASC(): LoyaltyProgramsNearNextTierOrder
    {
        if (!isset(self::$GAPASC)) {
            self::$GAPASC = new LoyaltyProgramsNearNextTierOrder('gap.asc');
        }
        return self::$GAPASC;
    }
    public static function GAPDESC(): LoyaltyProgramsNearNextTierOrder
    {
        if (!isset(self::$GAPDESC)) {
            self::$GAPDESC = new LoyaltyProgramsNearNextTierOrder('gap.desc');
        }
        return self::$GAPDESC;
    }
    public static function FIGURE(): LoyaltyProgramsNearNextTierOrder
    {
        if (!isset(self::$FIGURE)) {
            self::$FIGURE = new LoyaltyProgramsNearNextTierOrder('figure');
        }
        return self::$FIGURE;
    }
    public static function FIGUREASC(): LoyaltyProgramsNearNextTierOrder
    {
        if (!isset(self::$FIGUREASC)) {
            self::$FIGUREASC = new LoyaltyProgramsNearNextTierOrder('figure.asc');
        }
        return self::$FIGUREASC;
    }
    public static function FIGUREDESC(): LoyaltyProgramsNearNextTierOrder
    {
        if (!isset(self::$FIGUREDESC)) {
            self::$FIGUREDESC = new LoyaltyProgramsNearNextTierOrder('figure.desc');
        }
        return self::$FIGUREDESC;
    }
}
