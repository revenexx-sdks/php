<?php

namespace Revenexx\Enums;

use JsonSerializable;

class StageReachedBy implements JsonSerializable
{
    private static StageReachedBy $QUOTESENT;
    private static StageReachedBy $QUOTEACCEPTED;
    private static StageReachedBy $ORDERPLACED;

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

    public static function QUOTESENT(): StageReachedBy
    {
        if (!isset(self::$QUOTESENT)) {
            self::$QUOTESENT = new StageReachedBy('quote_sent');
        }
        return self::$QUOTESENT;
    }
    public static function QUOTEACCEPTED(): StageReachedBy
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new StageReachedBy('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): StageReachedBy
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new StageReachedBy('order_placed');
        }
        return self::$ORDERPLACED;
    }
}
