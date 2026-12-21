<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuotesCopyParts implements JsonSerializable
{
    private static QuotesCopyParts $ITEMS;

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

    public static function ITEMS(): QuotesCopyParts
    {
        if (!isset(self::$ITEMS)) {
            self::$ITEMS = new QuotesCopyParts('items');
        }
        return self::$ITEMS;
    }
}
