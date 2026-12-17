<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityDetailStatus implements JsonSerializable
{
    private static OpportunityDetailStatus $OPEN;
    private static OpportunityDetailStatus $WON;
    private static OpportunityDetailStatus $LOST;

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

    public static function OPEN(): OpportunityDetailStatus
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new OpportunityDetailStatus('open');
        }
        return self::$OPEN;
    }
    public static function WON(): OpportunityDetailStatus
    {
        if (!isset(self::$WON)) {
            self::$WON = new OpportunityDetailStatus('won');
        }
        return self::$WON;
    }
    public static function LOST(): OpportunityDetailStatus
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new OpportunityDetailStatus('lost');
        }
        return self::$LOST;
    }
}
