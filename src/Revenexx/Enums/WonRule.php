<?php

namespace Revenexx\Enums;

use JsonSerializable;

class WonRule implements JsonSerializable
{
    private static WonRule $QUOTEACCEPTED;
    private static WonRule $ORDERPLACED;
    private static WonRule $MANUAL;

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

    public static function QUOTEACCEPTED(): WonRule
    {
        if (!isset(self::$QUOTEACCEPTED)) {
            self::$QUOTEACCEPTED = new WonRule('quote_accepted');
        }
        return self::$QUOTEACCEPTED;
    }
    public static function ORDERPLACED(): WonRule
    {
        if (!isset(self::$ORDERPLACED)) {
            self::$ORDERPLACED = new WonRule('order_placed');
        }
        return self::$ORDERPLACED;
    }
    public static function MANUAL(): WonRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new WonRule('manual');
        }
        return self::$MANUAL;
    }
}
