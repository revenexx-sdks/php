<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CostCentersBudgetsListDiscarded implements JsonSerializable
{
    private static CostCentersBudgetsListDiscarded $INCLUDE;
    private static CostCentersBudgetsListDiscarded $ONLY;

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

    public static function INCLUDE(): CostCentersBudgetsListDiscarded
    {
        if (!isset(self::$INCLUDE)) {
            self::$INCLUDE = new CostCentersBudgetsListDiscarded('include');
        }
        return self::$INCLUDE;
    }
    public static function ONLY(): CostCentersBudgetsListDiscarded
    {
        if (!isset(self::$ONLY)) {
            self::$ONLY = new CostCentersBudgetsListDiscarded('only');
        }
        return self::$ONLY;
    }
}
