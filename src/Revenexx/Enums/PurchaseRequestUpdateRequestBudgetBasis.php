<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PurchaseRequestUpdateRequestBudgetBasis implements JsonSerializable
{
    private static PurchaseRequestUpdateRequestBudgetBasis $DISCOUNTED;
    private static PurchaseRequestUpdateRequestBudgetBasis $WITHCHARGES;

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

    public static function DISCOUNTED(): PurchaseRequestUpdateRequestBudgetBasis
    {
        if (!isset(self::$DISCOUNTED)) {
            self::$DISCOUNTED = new PurchaseRequestUpdateRequestBudgetBasis('discounted');
        }
        return self::$DISCOUNTED;
    }
    public static function WITHCHARGES(): PurchaseRequestUpdateRequestBudgetBasis
    {
        if (!isset(self::$WITHCHARGES)) {
            self::$WITHCHARGES = new PurchaseRequestUpdateRequestBudgetBasis('with_charges');
        }
        return self::$WITHCHARGES;
    }
}
