<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OpenStageReachedBy implements JsonSerializable
{
    private static OpenStageReachedBy $QUOTESENT;
    private static OpenStageReachedBy $QUOTEACCEPTED;
    private static OpenStageReachedBy $ORDERPLACED;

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

    public static function QUOTESENT(): OpenStageReachedBy
    {
        if (!isset(self::$QUOTESENT)) {
            self::$QUOTESENT = new OpenStageReachedBy('quote_sent');
        }
        return self::$QUOTESENT;
    }
    public static function QUOTEACCEPTED(): OpenStageReachedBy
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new OpenStageReachedBy('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): OpenStageReachedBy
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new OpenStageReachedBy('order_placed');
        }
        return self::$ORDERPLACED;
    }
}
