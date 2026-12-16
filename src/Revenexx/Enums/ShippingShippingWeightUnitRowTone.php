<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ShippingShippingWeightUnitRowTone implements JsonSerializable
{
    private static ShippingShippingWeightUnitRowTone $NEUTRAL;
    private static ShippingShippingWeightUnitRowTone $INFO;
    private static ShippingShippingWeightUnitRowTone $SUCCESS;
    private static ShippingShippingWeightUnitRowTone $WARNING;
    private static ShippingShippingWeightUnitRowTone $DANGER;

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

    public static function NEUTRAL(): ShippingShippingWeightUnitRowTone
    {
        if (!isset(self::$NEUTRAL)) {
            self::$NEUTRAL = new ShippingShippingWeightUnitRowTone('neutral');
        }
        return self::$NEUTRAL;
    }
    public static function INFO(): ShippingShippingWeightUnitRowTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new ShippingShippingWeightUnitRowTone('info');
        }
        return self::$INFO;
    }
    public static function SUCCESS(): ShippingShippingWeightUnitRowTone
    {
        if (!isset(self::$SUCCESS)) {
            self::$SUCCESS = new ShippingShippingWeightUnitRowTone('success');
        }
        return self::$SUCCESS;
    }
    public static function WARNING(): ShippingShippingWeightUnitRowTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new ShippingShippingWeightUnitRowTone('warning');
        }
        return self::$WARNING;
    }
    public static function DANGER(): ShippingShippingWeightUnitRowTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new ShippingShippingWeightUnitRowTone('danger');
        }
        return self::$DANGER;
    }
}
