<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PriceListKind implements JsonSerializable
{
    private static PriceListKind $STANDARD;
    private static PriceListKind $PROMOTION;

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

    public static function STANDARD(): PriceListKind
    {
        if (!isset(self::$STANDARD)) {
            self::$STANDARD = new PriceListKind('standard');
        }
        return self::$STANDARD;
    }
    public static function PROMOTION(): PriceListKind
    {
        if (!isset(self::$PROMOTION)) {
            self::$PROMOTION = new PriceListKind('promotion');
        }
        return self::$PROMOTION;
    }
}
