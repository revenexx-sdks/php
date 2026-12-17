<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineUpdateWonRule implements JsonSerializable
{
    private static PipelineUpdateWonRule $QUOTEACCEPTED;
    private static PipelineUpdateWonRule $ORDERPLACED;
    private static PipelineUpdateWonRule $MANUAL;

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

    public static function QUOTEACCEPTED(): PipelineUpdateWonRule
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new PipelineUpdateWonRule('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): PipelineUpdateWonRule
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new PipelineUpdateWonRule('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function MANUAL(): PipelineUpdateWonRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new PipelineUpdateWonRule('manual');
        }
        return self::$MANUAL;
    }
}
