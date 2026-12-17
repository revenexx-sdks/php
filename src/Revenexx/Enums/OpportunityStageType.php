<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityStageType implements JsonSerializable
{
    private static OpportunityStageType $OPEN;
    private static OpportunityStageType $WON;
    private static OpportunityStageType $LOST;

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

    public static function OPEN(): OpportunityStageType
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new OpportunityStageType('open');
        }
        return self::$OPEN;
    }
    public static function WON(): OpportunityStageType
    {
        if (!isset(self::$WON)) {
            self::$WON = new OpportunityStageType('won');
        }
        return self::$WON;
    }
    public static function LOST(): OpportunityStageType
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new OpportunityStageType('lost');
        }
        return self::$LOST;
    }
}
