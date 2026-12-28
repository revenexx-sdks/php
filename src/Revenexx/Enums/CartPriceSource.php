<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CartPriceSource implements JsonSerializable
{
    private static CartPriceSource $PRICES;
    private static CartPriceSource $AGREED;
    private static CartPriceSource $NONE;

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

    public static function PRICES(): CartPriceSource
    {
        if (!isset(self::$PRICES)) {
            self::$PRICES = new CartPriceSource('prices');
        }
        return self::$PRICES;
    }
    public static function AGREED(): CartPriceSource
    {
        if (!isset(self::$AGREED)) {
            self::$AGREED = new CartPriceSource('agreed');
        }
        return self::$AGREED;
    }
    public static function NONE(): CartPriceSource
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new CartPriceSource('none');
        }
        return self::$NONE;
    }
}
