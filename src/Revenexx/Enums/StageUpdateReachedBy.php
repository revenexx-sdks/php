<?php

namespace Revenexx\Enums;

use JsonSerializable;

class StageUpdateReachedBy implements JsonSerializable
{
    private static StageUpdateReachedBy $QUOTESENT;
    private static StageUpdateReachedBy $QUOTEACCEPTED;
    private static StageUpdateReachedBy $ORDERPLACED;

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

    public static function QUOTESENT(): StageUpdateReachedBy
    {
        if (!isset(self::$QUOTESENT)) {
            self::$QUOTESENT = new StageUpdateReachedBy('quote_sent');
        }
        return self::$QUOTESENT;
    }
    public static function QUOTEACCEPTED(): StageUpdateReachedBy
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new StageUpdateReachedBy('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): StageUpdateReachedBy
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new StageUpdateReachedBy('order_placed');
        }
        return self::$ORDERPLACED;
    }
}
