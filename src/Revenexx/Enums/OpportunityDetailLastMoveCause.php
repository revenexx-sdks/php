<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpportunityDetailLastMoveCause implements JsonSerializable
{
    private static OpportunityDetailLastMoveCause $CREATED;
    private static OpportunityDetailLastMoveCause $MANUAL;
    private static OpportunityDetailLastMoveCause $QUOTESENT;
    private static OpportunityDetailLastMoveCause $QUOTEACCEPTED;
    private static OpportunityDetailLastMoveCause $ORDERPLACED;
    private static OpportunityDetailLastMoveCause $QUOTEENDED;
    private static OpportunityDetailLastMoveCause $PIPELINECHANGED;
    private static OpportunityDetailLastMoveCause $REOPENED;
    private static OpportunityDetailLastMoveCause $RESTORED;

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

    public static function CREATED(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$CREATED)) {
            self::$CREATED = new OpportunityDetailLastMoveCause('created');
        }
        return self::$CREATED;
    }
    public static function MANUAL(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new OpportunityDetailLastMoveCause('manual');
        }
        return self::$MANUAL;
    }
    public static function QUOTESENT(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$QUOTESENT)) {
            self::$QUOTESENT = new OpportunityDetailLastMoveCause('quote_sent');
        }
        return self::$QUOTESENT;
    }
    public static function QUOTEACCEPTED(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new OpportunityDetailLastMoveCause('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new OpportunityDetailLastMoveCause('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function QUOTEENDED(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$QUOTEENDED)) {
            self::$QUOTEENDED = new OpportunityDetailLastMoveCause('quote_ended');
        }
        return self::$QUOTEENDED;
    }
    public static function PIPELINECHANGED(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$PIPELINECHANGED)) {
            self::$PIPELINECHANGED = new OpportunityDetailLastMoveCause('pipeline_changed');
        }
        return self::$PIPELINECHANGED;
    }
    public static function REOPENED(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$REOPENED)) {
            self::$REOPENED = new OpportunityDetailLastMoveCause('reopened');
        }
        return self::$REOPENED;
    }
    public static function RESTORED(): OpportunityDetailLastMoveCause
    {
        if (!isset(self::$RESTORED)) {
            self::$RESTORED = new OpportunityDetailLastMoveCause('restored');
        }
        return self::$RESTORED;
    }
}
