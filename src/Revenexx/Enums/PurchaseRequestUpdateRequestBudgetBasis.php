<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PurchaseRequestUpdateRequestBudgetBasis implements JsonSerializable
{
    private static PurchaseRequestUpdateRequestBudgetBasis $DISCOUNTED;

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
}
