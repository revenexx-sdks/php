<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineUpdateValueBasis implements JsonSerializable
{
    private static PipelineUpdateValueBasis $GOODSNET;
    private static PipelineUpdateValueBasis $GRANDTOTAL;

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

    public static function GOODSNET(): PipelineUpdateValueBasis
    {
        if (!isset(self::$GOODSNET)) {
            self::$GOODSNET = new PipelineUpdateValueBasis('goods_net');
        }
        return self::$GOODSNET;
    }
    public static function GRANDTOTAL(): PipelineUpdateValueBasis
    {
        if (!isset(self::$GRANDTOTAL)) {
            self::$GRANDTOTAL = new PipelineUpdateValueBasis('grand_total');
        }
        return self::$GRANDTOTAL;
    }
}
