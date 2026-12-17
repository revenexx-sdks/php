<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineWonRule implements JsonSerializable
{
    private static PipelineWonRule $QUOTEACCEPTED;
    private static PipelineWonRule $ORDERPLACED;
    private static PipelineWonRule $MANUAL;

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

    public static function QUOTEACCEPTED(): PipelineWonRule
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new PipelineWonRule('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): PipelineWonRule
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new PipelineWonRule('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function MANUAL(): PipelineWonRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new PipelineWonRule('manual');
        }
        return self::$MANUAL;
    }
}
