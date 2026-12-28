<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PurchaseRequestBudgetBasis implements JsonSerializable
{
    private static PurchaseRequestBudgetBasis $DISCOUNTED;
    private static PurchaseRequestBudgetBasis $WITHCHARGES;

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

    public static function DISCOUNTED(): PurchaseRequestBudgetBasis
    {
        if (!isset(self::$DISCOUNTED)) {
            self::$DISCOUNTED = new PurchaseRequestBudgetBasis('discounted');
        }
        return self::$DISCOUNTED;
    }
    public static function WITHCHARGES(): PurchaseRequestBudgetBasis
    {
        if (!isset(self::$WITHCHARGES)) {
            self::$WITHCHARGES = new PurchaseRequestBudgetBasis('with_charges');
        }
        return self::$WITHCHARGES;
    }
}
