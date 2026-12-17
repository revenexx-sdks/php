<?php

namespace Revenexx\Enums;

use JsonSerializable;

class StageCreateReachedBy implements JsonSerializable
{
    private static StageCreateReachedBy $QUOTESENT;
    private static StageCreateReachedBy $QUOTEACCEPTED;
    private static StageCreateReachedBy $ORDERPLACED;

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

    public static function QUOTESENT(): StageCreateReachedBy
    {
        if (!isset(self::$QUOTESENT)) {
            self::$QUOTESENT = new StageCreateReachedBy('quote_sent');
        }
        return self::$QUOTESENT;
    }
    public static function QUOTEACCEPTED(): StageCreateReachedBy
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new StageCreateReachedBy('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): StageCreateReachedBy
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new StageCreateReachedBy('order_placed');
        }
        return self::$ORDERPLACED;
    }
}
