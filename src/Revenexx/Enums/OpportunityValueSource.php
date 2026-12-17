<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityValueSource implements JsonSerializable
{
    private static OpportunityValueSource $ESTIMATE;
    private static OpportunityValueSource $QUOTE;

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

    public static function ESTIMATE(): OpportunityValueSource
    {
        if (!isset(self::$ESTIMATE)) {
            self::$ESTIMATE = new OpportunityValueSource('estimate');
        }
        return self::$ESTIMATE;
    }
    public static function QUOTE(): OpportunityValueSource
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new OpportunityValueSource('quote');
        }
        return self::$QUOTE;
    }
}
