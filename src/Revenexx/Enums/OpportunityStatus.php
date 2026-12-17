<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityStatus implements JsonSerializable
{
    private static OpportunityStatus $OPEN;
    private static OpportunityStatus $WON;
    private static OpportunityStatus $LOST;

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

    public static function OPEN(): OpportunityStatus
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new OpportunityStatus('open');
        }
        return self::$OPEN;
    }
    public static function WON(): OpportunityStatus
    {
        if (!isset(self::$WON)) {
            self::$WON = new OpportunityStatus('won');
        }
        return self::$WON;
    }
    public static function LOST(): OpportunityStatus
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new OpportunityStatus('lost');
        }
        return self::$LOST;
    }
}
