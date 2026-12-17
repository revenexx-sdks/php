<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ValueBasis implements JsonSerializable
{
    private static ValueBasis $GOODSNET;
    private static ValueBasis $GRANDTOTAL;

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

    public static function GOODSNET(): ValueBasis
    {
        if (!isset(self::$GOODSNET)) {
            self::$GOODSNET = new ValueBasis('goods_net');
        }
        return self::$GOODSNET;
    }
    public static function GRANDTOTAL(): ValueBasis
    {
        if (!isset(self::$GRANDTOTAL)) {
            self::$GRANDTOTAL = new ValueBasis('grand_total');
        }
        return self::$GRANDTOTAL;
    }
}
