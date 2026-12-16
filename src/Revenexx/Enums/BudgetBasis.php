<?php

namespace Revenexx\Enums;

use JsonSerializable;

class BudgetBasis implements JsonSerializable
{
    private static BudgetBasis $DISCOUNTED;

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

    public static function DISCOUNTED(): BudgetBasis
    {
        if (!isset(self::$DISCOUNTED)) {
            self::$DISCOUNTED = new BudgetBasis('discounted');
        }
        return self::$DISCOUNTED;
    }
}
