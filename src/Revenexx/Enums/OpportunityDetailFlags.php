<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityDetailFlags implements JsonSerializable
{
    private static OpportunityDetailFlags $QUOTEENDED;
    private static OpportunityDetailFlags $STUCK;
    private static OpportunityDetailFlags $CLOSEDATEPASSED;
    private static OpportunityDetailFlags $OWNERINACTIVE;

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

    public static function QUOTEENDED(): OpportunityDetailFlags
    {
        if (!isset(self::$QUOTEENDED)) {
            self::$QUOTEENDED = new OpportunityDetailFlags('quote_ended');
        }
        return self::$QUOTEENDED;
    }
    public static function STUCK(): OpportunityDetailFlags
    {
        if (!isset(self::$STUCK)) {
            self::$STUCK = new OpportunityDetailFlags('stuck');
        }
        return self::$STUCK;
    }
    public static function CLOSEDATEPASSED(): OpportunityDetailFlags
    {
        if (!isset(self::$CLOSEDATEPASSED)) {
            self::$CLOSEDATEPASSED = new OpportunityDetailFlags('close_date_passed');
        }
        return self::$CLOSEDATEPASSED;
    }
    public static function OWNERINACTIVE(): OpportunityDetailFlags
    {
        if (!isset(self::$OWNERINACTIVE)) {
            self::$OWNERINACTIVE = new OpportunityDetailFlags('owner_inactive');
        }
        return self::$OWNERINACTIVE;
    }
}
