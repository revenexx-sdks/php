<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DirectOrderBudgetBasis implements JsonSerializable
{
    private static DirectOrderBudgetBasis $DISCOUNTED;
    private static DirectOrderBudgetBasis $WITHCHARGES;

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

    public static function DISCOUNTED(): DirectOrderBudgetBasis
    {
        if (!isset(self::$DISCOUNTED)) {
            self::$DISCOUNTED = new DirectOrderBudgetBasis('discounted');
        }
        return self::$DISCOUNTED;
    }
    public static function WITHCHARGES(): DirectOrderBudgetBasis
    {
        if (!isset(self::$WITHCHARGES)) {
            self::$WITHCHARGES = new DirectOrderBudgetBasis('with_charges');
        }
        return self::$WITHCHARGES;
    }
}
