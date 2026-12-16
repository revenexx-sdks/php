<?php

namespace Revenexx\Enums;

use JsonSerializable;

class VoucherBatchDisabledStatus implements JsonSerializable
{
    private static VoucherBatchDisabledStatus $ACTIVE;
    private static VoucherBatchDisabledStatus $DISABLED;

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

    public static function ACTIVE(): VoucherBatchDisabledStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new VoucherBatchDisabledStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function DISABLED(): VoucherBatchDisabledStatus
    {
        if (!isset(self::$DISABLED)) {
            self::$DISABLED = new VoucherBatchDisabledStatus('disabled');
        }
        return self::$DISABLED;
    }
}
