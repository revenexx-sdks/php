<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityDetailValueSource implements JsonSerializable
{
    private static OpportunityDetailValueSource $ESTIMATE;
    private static OpportunityDetailValueSource $QUOTE;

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

    public static function ESTIMATE(): OpportunityDetailValueSource
    {
        if (!isset(self::$ESTIMATE)) {
            self::$ESTIMATE = new OpportunityDetailValueSource('estimate');
        }
        return self::$ESTIMATE;
    }
    public static function QUOTE(): OpportunityDetailValueSource
    {
        if (!isset(self::$QUOTE)) {
            self::$QUOTE = new OpportunityDetailValueSource('quote');
        }
        return self::$QUOTE;
    }
}
