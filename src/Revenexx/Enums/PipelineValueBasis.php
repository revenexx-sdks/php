<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PipelineValueBasis implements JsonSerializable
{
    private static PipelineValueBasis $GOODSNET;
    private static PipelineValueBasis $GRANDTOTAL;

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

    public static function GOODSNET(): PipelineValueBasis
    {
        if (!isset(self::$GOODSNET)) {
            self::$GOODSNET = new PipelineValueBasis('goods_net');
        }
        return self::$GOODSNET;
    }
    public static function GRANDTOTAL(): PipelineValueBasis
    {
        if (!isset(self::$GRANDTOTAL)) {
            self::$GRANDTOTAL = new PipelineValueBasis('grand_total');
        }
        return self::$GRANDTOTAL;
    }
}
