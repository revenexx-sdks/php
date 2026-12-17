<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineCreateWonRule implements JsonSerializable
{
    private static PipelineCreateWonRule $QUOTEACCEPTED;
    private static PipelineCreateWonRule $ORDERPLACED;
    private static PipelineCreateWonRule $MANUAL;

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

    public static function QUOTEACCEPTED(): PipelineCreateWonRule
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new PipelineCreateWonRule('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): PipelineCreateWonRule
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new PipelineCreateWonRule('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function MANUAL(): PipelineCreateWonRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new PipelineCreateWonRule('manual');
        }
        return self::$MANUAL;
    }
}
