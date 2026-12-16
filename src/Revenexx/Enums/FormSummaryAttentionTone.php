<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormSummaryAttentionTone implements JsonSerializable
{
    private static FormSummaryAttentionTone $DANGER;
    private static FormSummaryAttentionTone $WARNING;
    private static FormSummaryAttentionTone $INFO;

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

    public static function DANGER(): FormSummaryAttentionTone
    {
        if (!isset(self::$DANGER)) {
            self::$DANGER = new FormSummaryAttentionTone('danger');
        }
        return self::$DANGER;
    }
    public static function WARNING(): FormSummaryAttentionTone
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new FormSummaryAttentionTone('warning');
        }
        return self::$WARNING;
    }
    public static function INFO(): FormSummaryAttentionTone
    {
        if (!isset(self::$INFO)) {
            self::$INFO = new FormSummaryAttentionTone('info');
        }
        return self::$INFO;
    }
}
