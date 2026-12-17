<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineCreateValueBasis implements JsonSerializable
{
    private static PipelineCreateValueBasis $GOODSNET;
    private static PipelineCreateValueBasis $GRANDTOTAL;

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

    public static function GOODSNET(): PipelineCreateValueBasis
    {
        if (!isset(self::$GOODSNET)) {
            self::$GOODSNET = new PipelineCreateValueBasis('goods_net');
        }
        return self::$GOODSNET;
    }
    public static function GRANDTOTAL(): PipelineCreateValueBasis
    {
        if (!isset(self::$GRANDTOTAL)) {
            self::$GRANDTOTAL = new PipelineCreateValueBasis('grand_total');
        }
        return self::$GRANDTOTAL;
    }
}
