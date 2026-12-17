<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityDetailStageType implements JsonSerializable
{
    private static OpportunityDetailStageType $OPEN;
    private static OpportunityDetailStageType $WON;
    private static OpportunityDetailStageType $LOST;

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

    public static function OPEN(): OpportunityDetailStageType
    {
        if (!isset(self::$OPEN)) {
            self::$OPEN = new OpportunityDetailStageType('open');
        }
        return self::$OPEN;
    }
    public static function WON(): OpportunityDetailStageType
    {
        if (!isset(self::$WON)) {
            self::$WON = new OpportunityDetailStageType('won');
        }
        return self::$WON;
    }
    public static function LOST(): OpportunityDetailStageType
    {
        if (!isset(self::$LOST)) {
            self::$LOST = new OpportunityDetailStageType('lost');
        }
        return self::$LOST;
    }
}
