<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityFlags implements JsonSerializable
{
    private static OpportunityFlags $QUOTEENDED;
    private static OpportunityFlags $STUCK;
    private static OpportunityFlags $CLOSEDATEPASSED;
    private static OpportunityFlags $OWNERINACTIVE;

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

    public static function QUOTEENDED(): OpportunityFlags
    {
        if (!isset(self::$QUOTEENDED)) {
            self::$QUOTEENDED = new OpportunityFlags('quote_ended');
        }
        return self::$QUOTEENDED;
    }
    public static function STUCK(): OpportunityFlags
    {
        if (!isset(self::$STUCK)) {
            self::$STUCK = new OpportunityFlags('stuck');
        }
        return self::$STUCK;
    }
    public static function CLOSEDATEPASSED(): OpportunityFlags
    {
        if (!isset(self::$CLOSEDATEPASSED)) {
            self::$CLOSEDATEPASSED = new OpportunityFlags('close_date_passed');
        }
        return self::$CLOSEDATEPASSED;
    }
    public static function OWNERINACTIVE(): OpportunityFlags
    {
        if (!isset(self::$OWNERINACTIVE)) {
            self::$OWNERINACTIVE = new OpportunityFlags('owner_inactive');
        }
        return self::$OWNERINACTIVE;
    }
}
