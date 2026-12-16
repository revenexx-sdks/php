<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionSweepResultSkipped implements JsonSerializable
{
    private static PromotionSweepResultSkipped $DISABLED;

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

    public static function DISABLED(): PromotionSweepResultSkipped
    {
        if (!isset(self::$DISABLED)) {
            self::$DISABLED = new PromotionSweepResultSkipped('disabled');
        }
        return self::$DISABLED;
    }
}
