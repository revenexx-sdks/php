<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PromotionPurgeResultSkipped implements JsonSerializable
{
    private static PromotionPurgeResultSkipped $RETENTIONUNREADABLE;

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

    public static function RETENTIONUNREADABLE(): PromotionPurgeResultSkipped
    {
        if (!isset(self::$RETENTIONUNREADABLE)) {
            self::$RETENTIONUNREADABLE = new PromotionPurgeResultSkipped('retention_unreadable');
        }
        return self::$RETENTIONUNREADABLE;
    }
}
