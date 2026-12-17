<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityLastMoveCause implements JsonSerializable
{
    private static OpportunityLastMoveCause $CREATED;
    private static OpportunityLastMoveCause $MANUAL;
    private static OpportunityLastMoveCause $QUOTESENT;
    private static OpportunityLastMoveCause $QUOTEACCEPTED;
    private static OpportunityLastMoveCause $ORDERPLACED;
    private static OpportunityLastMoveCause $QUOTEENDED;
    private static OpportunityLastMoveCause $PIPELINECHANGED;
    private static OpportunityLastMoveCause $REOPENED;
    private static OpportunityLastMoveCause $RESTORED;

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

    public static function CREATED(): OpportunityLastMoveCause
    {
        if (!isset(self::$CREATED)) {
            self::$CREATED = new OpportunityLastMoveCause('created');
        }
        return self::$CREATED;
    }
    public static function MANUAL(): OpportunityLastMoveCause
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new OpportunityLastMoveCause('manual');
        }
        return self::$MANUAL;
    }
    public static function QUOTESENT(): OpportunityLastMoveCause
    {
        if (!isset(self::$QUOTESENT)) {
            self::$QUOTESENT = new OpportunityLastMoveCause('quote_sent');
        }
        return self::$QUOTESENT;
    }
    public static function QUOTEACCEPTED(): OpportunityLastMoveCause
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new OpportunityLastMoveCause('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): OpportunityLastMoveCause
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new OpportunityLastMoveCause('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function QUOTEENDED(): OpportunityLastMoveCause
    {
        if (!isset(self::$QUOTEENDED)) {
            self::$QUOTEENDED = new OpportunityLastMoveCause('quote_ended');
        }
        return self::$QUOTEENDED;
    }
    public static function PIPELINECHANGED(): OpportunityLastMoveCause
    {
        if (!isset(self::$PIPELINECHANGED)) {
            self::$PIPELINECHANGED = new OpportunityLastMoveCause('pipeline_changed');
        }
        return self::$PIPELINECHANGED;
    }
    public static function REOPENED(): OpportunityLastMoveCause
    {
        if (!isset(self::$REOPENED)) {
            self::$REOPENED = new OpportunityLastMoveCause('reopened');
        }
        return self::$REOPENED;
    }
    public static function RESTORED(): OpportunityLastMoveCause
    {
        if (!isset(self::$RESTORED)) {
            self::$RESTORED = new OpportunityLastMoveCause('restored');
        }
        return self::$RESTORED;
    }
}
