<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuotesListOrigin implements JsonSerializable
{
    private static QuotesListOrigin $BUYER;
    private static QuotesListOrigin $SELLER;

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

    public static function BUYER(): QuotesListOrigin
    {
        if (!isset(self::$BUYER)) {
            self::$BUYER = new QuotesListOrigin('buyer');
        }
        return self::$BUYER;
    }
    public static function SELLER(): QuotesListOrigin
    {
        if (!isset(self::$SELLER)) {
            self::$SELLER = new QuotesListOrigin('seller');
        }
        return self::$SELLER;
    }
}
