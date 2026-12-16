<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PurchaseRequestImportRequestUnmatched implements JsonSerializable
{
    private static PurchaseRequestImportRequestUnmatched $REJECT;
    private static PurchaseRequestImportRequestUnmatched $HISTORY;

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

    public static function REJECT(): PurchaseRequestImportRequestUnmatched
    {
        if (!isset(self::$REJECT)) {
            self::$REJECT = new PurchaseRequestImportRequestUnmatched('reject');
        }
        return self::$REJECT;
    }
    public static function HISTORY(): PurchaseRequestImportRequestUnmatched
    {
        if (!isset(self::$HISTORY)) {
            self::$HISTORY = new PurchaseRequestImportRequestUnmatched('history');
        }
        return self::$HISTORY;
    }
}
